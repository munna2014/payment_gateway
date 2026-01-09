<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .table-header {
            background: #f8f9fa;
            padding: 15px 20px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn-add {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            font-size: 14px;
            text-decoration: none;
        }
        .btn-view { background: #007bff; color: white; }
        .btn-edit { background: #dc3545; color: white; }
        .btn-pay { background: #28a745; color: white; }
        .action-btn {
            padding: 4px 8px;
            border: none;
            border-radius: 3px;
            font-size: 12px;
            margin: 0 2px;
            text-decoration: none;
            display: inline-block;
        }
        .alert {
            margin: 20px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(request('payment') == 'success')
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Payment completed successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(request('payment') == 'cancelled')
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                Payment was cancelled.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-container">
            <div class="table-header">
                <h5 class="mb-0">Student List</h5>
                <a href="{{ route('students.create') }}" class="btn-add">Add Student</a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Date of Birth</th>
                            <th>Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone ?? '-' }}</td>
                            <td>{{ $student->date_of_birth ? $student->date_of_birth->format('d/m/Y') : '-' }}</td>
                            <td>{{ Str::limit($student->address, 30) ?? '-' }}</td>
                            <td>
                                <a href="{{ route('students.show', $student) }}" class="action-btn btn-view">View</a>
                                <form method="POST" action="{{ route('students.destroy', $student) }}" style="display: inline;" 
                                      onsubmit="return confirm('Are you sure you want to delete this student?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn btn-edit">Delete</button>
                                </form>
                                <form method="POST" action="{{ route('students.pay-fees', $student) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="action-btn btn-pay">Pay Fees</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                No students found. <a href="{{ route('students.create') }}" class="text-primary">Add your first student</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>