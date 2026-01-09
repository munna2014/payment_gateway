<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Fees - {{ $student->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Pay Student Fees</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Student Information</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <th>Name:</th>
                                        <td>{{ $student->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email:</th>
                                        <td>{{ $student->email }}</td>
                                    </tr>
                                    <tr>
                                        <th>Phone:</th>
                                        <td>{{ $student->phone ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Address:</th>
                                        <td>{{ $student->address ?? 'N/A' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5>Payment Details</h5>
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6>Fee Amount</h6>
                                        <div class="row">
                                            <div class="col-6">
                                                <label>USD (Stripe)</label>
                                                <div class="input-group mb-2">
                                                    <span class="input-group-text">$</span>
                                                    <input type="number" class="form-control" id="amountUSD" value="50.00" step="0.01" min="1" onchange="convertCurrency()">
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <label>INR (PhonePe)</label>
                                                <div class="input-group mb-2">
                                                    <span class="input-group-text">₹</span>
                                                    <input type="number" class="form-control" id="amountINR" value="4150.00" step="0.01" min="1" onchange="convertCurrencyReverse()">
                                                </div>
                                            </div>
                                        </div>
                                        <small class="text-muted">Exchange Rate: 1 USD = 83 INR (approx)</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="text-center">
                            <h5>Select Payment Method</h5>
                            <div class="d-grid gap-2 col-8 mx-auto mt-3">
                                <button onclick="payWithPhonePe()" class="btn btn-primary btn-lg">
                                    📱 Pay with PhonePe (Demo)
                                </button>
                                <button onclick="payWithStripe()" class="btn btn-success btn-lg">
                                    💳 Pay with Stripe (Real API)
                                </button>
                                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                                    Cancel
                                </a>
                            </div>
                        </div>
                        
                        <script>
                        const exchangeRate = 83; // 1 USD = 83 INR (approximate)
                        
                        function convertCurrency() {
                            const usd = parseFloat(document.getElementById('amountUSD').value);
                            const inr = (usd * exchangeRate).toFixed(2);
                            document.getElementById('amountINR').value = inr;
                        }
                        
                        function convertCurrencyReverse() {
                            const inr = parseFloat(document.getElementById('amountINR').value);
                            const usd = (inr / exchangeRate).toFixed(2);
                            document.getElementById('amountUSD').value = usd;
                        }
                        
                        function payWithPhonePe() {
                            const amountINR = document.getElementById('amountINR').value;
                            window.location.href = '{{ route("phonepe.gateway", $student->id) }}?amount=' + amountINR + '&currency=INR';
                        }
                        
                        function payWithStripe() {
                            const amountUSD = document.getElementById('amountUSD').value;
                            window.location.href = '{{ route("stripe.gateway", $student->id) }}?amount=' + amountUSD + '&currency=USD';
                        }
                        </script>
                        
                        <div class="mt-4">
                            <small class="text-muted">
                                <strong>PhonePe:</strong> Simulated payment for demonstration<br>
                                <strong>Stripe:</strong> Real payment gateway (test mode)
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>