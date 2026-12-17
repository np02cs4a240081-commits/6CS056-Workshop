
<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>
    <h1>Student List</h1>

    <a href="{{ route('students.create') }}">Add Student</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @forelse($students as $student)
        <p>
            Name: {{ $student->name }} |
            Email: {{ $student->email }} |
            Phone: {{ $student->phone }}
        </p>
    @empty
        <p>No students found.</p>
    @endforelse
</body>
</html>
