<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhonePe Payment Gateway</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .phonepe-header {
            background: linear-gradient(135deg, #5f2c82, #49a09d);
            color: white;
            padding: 20px 0;
        }
        .payment-card {
            max-width: 500px;
            margin: 0 auto;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .amount-display {
            font-size: 2.5rem;
            font-weight: bold;
            color: #5f2c82;
        }
    </style>
</head>
<body class="bg-light">
    <div class="phonepe-header text-center">
        <h2>📱 PhonePe Payment Gateway</h2>
        <p class="mb-0">Secure Payment Processing</p>
    </div>

    <div class="container mt-4">
        <div class="payment-card">
            <div class="card">
                <div class="card-header bg-white text-center">
                    <h5>Payment Details</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="amount-display">₹{{ number_format($amount, 2) }}</div>
                        <small class="text-muted">Student Registration Fee (INR)</small>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6"><strong>Student:</strong></div>
                        <div class="col-6">{{ $student->name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6"><strong>Email:</strong></div>
                        <div class="col-6">{{ $student->email }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6"><strong>Transaction ID:</strong></div>
                        <div class="col-6"><small>{{ $transaction_id }}</small></div>
                    </div>

                    <hr>

                    <div class="text-center">
                        <p class="text-muted mb-3">
                            <i class="fas fa-shield-alt"></i> 
                            This is a simulated PhonePe payment for demonstration purposes
                        </p>
                        
                        <div class="d-grid gap-2">
                            <a href="{{ route('phonepe.status', $student->id) }}?status=success" 
                               class="btn btn-success btn-lg">
                                ✅ Simulate Successful Payment
                            </a>
                            <a href="{{ route('phonepe.status', $student->id) }}?status=failed" 
                               class="btn btn-danger">
                                ❌ Simulate Failed Payment
                            </a>
                            <a href="{{ route('students.index') }}" 
                               class="btn btn-secondary">
                                Cancel Payment
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="text-center">
            <small class="text-muted">
                In production, this would redirect to the actual PhonePe payment interface.<br>
                For demo purposes, you can simulate success or failure.
            </small>
        </div>
    </div>
</body>
</html>