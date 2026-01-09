<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string'
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('success', 'Student created successfully!');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string'
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }

    public function payFees(Student $student)
    {
        return view('students.pay-fee', compact('student'));
    }

    public function initializeStripe($id)
    {
        $student = Student::findOrFail($id);
        $amount = request()->get('amount', 50.00); // USD amount
        $currency = request()->get('currency', 'USD');
        $amountInCents = $amount * 100; // Convert to cents for Stripe
        
        try {
            // Set Stripe API key
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
            
            // Create Stripe Checkout Session
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [
                    [
                        'price_data' => [
                            'currency' => 'usd',
                            'product_data' => [
                                'name' => 'Student Fees - ' . $student->name,
                                'description' => 'Registration fee for student ID: ' . $student->id,
                            ],
                            'unit_amount' => $amountInCents,
                        ],
                        'quantity' => 1,
                    ],
                ],
                'mode' => 'payment',
                'success_url' => route('stripe.success', $student->id) . '?amount=' . $amount . '&currency=' . $currency,
                'cancel_url' => route('stripe.cancel', $student->id),
                'metadata' => [
                    'student_id' => $student->id,
                    'student_name' => $student->name,
                    'student_email' => $student->email,
                    'amount' => $amount,
                    'currency' => $currency,
                ],
            ]);

            // Redirect to Stripe Checkout
            return redirect()->away($session->url);
            
        } catch (\Exception $e) {
            return response('Stripe Error: ' . $e->getMessage() . '<br><br><a href="' . route('students.index') . '">Back to Students</a>');
        }
    }

    public function stripeSuccess($id)
    {
        $student = Student::findOrFail($id);
        $amount = request()->get('amount', 50.00);
        $currency = request()->get('currency', 'USD');
        $symbol = $currency === 'USD' ? '$' : '₹';
        return redirect()->route('students.index')->with('success', 'Stripe payment successful for ' . $student->name . '! Amount: ' . $symbol . number_format($amount, 2));
    }

    public function stripeCancel($id)
    {
        $student = Student::findOrFail($id);
        return redirect()->route('students.index')->with('error', 'Stripe payment cancelled for ' . $student->name);
    }

    public function initializePhonePe($id)
    {
        $item = Student::findOrFail($id);
        $amount = request()->get('amount', 4150.00); // INR amount
        $currency = request()->get('currency', 'INR');
        
        return view('students.phonepe-payment', [
            'student' => $item,
            'amount' => $amount,
            'currency' => $currency,
            'transaction_id' => 'TXN_' . time() . '_' . $item->id
        ]);
    }

    public function phonePeCallback(Request $request, $id)
    {
        return redirect()->route('phonepe.status', $id);
    }

    public function phonePeStatus($id)
    {
        $student = Student::findOrFail($id);
        $status = request()->get('status', 'unknown');
        
        if ($status === 'success') {
            return redirect()->route('students.index')->with('success', 'PhonePe payment successful for ' . $student->name . '! Amount: ₹' . number_format(request()->get('amount', 4150), 2));
        } elseif ($status === 'failed') {
            return redirect()->route('students.index')->with('error', 'PhonePe payment failed for ' . $student->name . '. Please try again.');
        } else {
            return redirect()->route('students.index')->with('info', 'Payment status unknown for ' . $student->name);
        }
    }
}