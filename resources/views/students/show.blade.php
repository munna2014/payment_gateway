<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Student Details</h5>
                        <div>
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form method="POST" action="{{ route('students.destroy', $student) }}" style="display: inline;" 
                                  onsubmit="return confirm('Are you sure you want to delete this student?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">ID:</label>
                                    <p class="form-control-plaintext">{{ $student->id }}</p>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Name:</label>
                                    <p class="form-control-plaintext">{{ $student->name }}</p>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Email:</label>
                                    <p class="form-control-plaintext">{{ $student->email }}</p>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Phone:</label>
                                    <p class="form-control-plaintext">{{ $student->phone ?? 'Not provided' }}</p>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Date of Birth:</label>
                                    <p class="form-control-plaintext">
                                        {{ $student->date_of_birth ? $student->date_of_birth->format('F j, Y') : 'Not provided' }}
                                    </p>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Age:</label>
                                    <p class="form-control-plaintext">
                                        {{ $student->date_of_birth ? $student->date_of_birth->age . ' years old' : 'Not available' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Address:</label>
                            <p class="form-control-plaintext">{{ $student->address ?? 'Not provided' }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Registered:</label>
                            <p class="form-control-plaintext">{{ $student->created_at->format('F j, Y \a\t g:i A') }}</p>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('index') }}" class="btn btn-secondary">Back to List</a>
                            <form method="POST" action="{{ route('students.pay-fees', $student) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-success">Pay Fees ($50.00)</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>