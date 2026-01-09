<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// Test route (put this first to test)
Route::get('/test-stripe/{id}', function($id) {
    return 'Stripe test route works for ID: ' . $id;
});

// Stripe routes (put these early to avoid conflicts)
Route::get('/stripe/gateway/{id}', [StudentController::class, 'initializeStripe'])->name('stripe.gateway');
Route::get('/stripe/success/{id}', [StudentController::class, 'stripeSuccess'])->name('stripe.success');
Route::get('/stripe/cancel/{id}', [StudentController::class, 'stripeCancel'])->name('stripe.cancel');

// PhonePe routes
Route::get('/phonepe/gateway/{id}', [StudentController::class, 'initializePhonePe'])->name('phonepe.gateway');
Route::post('/phonepe/callback/{id}', [StudentController::class, 'phonePeCallback'])->name('phonepe.callback');
Route::get('/phonepe/status/{id}', [StudentController::class, 'phonePeStatus'])->name('phonepe.status');

// Student routes
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
Route::post('/students/{student}/pay-fees', [StudentController::class, 'payFees'])->name('students.pay-fees');

// Homepage (put this last)
Route::get('/', [StudentController::class, 'index']);