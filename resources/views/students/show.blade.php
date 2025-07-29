<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Student Details</h2>

    <!-- Back to List Button -->
    <a href="{{ route('students.index') }}" class="btn btn-secondary mb-3">Back to List</a>

    <div class="card">
        <div class="card-header">
            <strong>{{ $student->name }}</strong>
        </div>
        <div class="card-body">
            <p><strong>Roll Number:</strong> {{ $student->roll_number }}</p>
            <p><strong>Class:</strong> {{ $student->class }}</p>
            <p><strong>Section:</strong> {{ $student->section }}</p>
            <p><strong>Email:</strong> {{ $student->email }}</p>
            <p><strong>Created At:</strong> {{ $student->created_at->format('Y-m-d H:i') }}</p>
            <p><strong>Last Updated:</strong> {{ $student->updated_at->format('Y-m-d H:i') }}</p>
        </div>
    </div>
</div>

</body>
</html>
