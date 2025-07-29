<!DOCTYPE html>
<html>
<head>
    <title>Add New Student</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Add New Student</h2>

    <!-- Back to List Button -->
    <a href="{{ route('students.index') }}" class="btn btn-secondary mb-3">Back to List</a>

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> Please fix the following issues:<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Create Form -->
    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Name:</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label>Roll Number:</label>
            <input type="text" name="roll_number" class="form-control" value="{{ old('roll_number') }}" required>
        </div>

        <div class="mb-3">
            <label>Class:</label>
            <input type="text" name="class" class="form-control" value="{{ old('class') }}" required>
        </div>

        <div class="mb-3">
            <label>Section:</label>
            <input type="text" name="section" class="form-control" value="{{ old('section') }}" required>
        </div>

        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <button type="submit" class="btn btn-success">Save Student</button>
    </form>
</div>

</body>
</html>
