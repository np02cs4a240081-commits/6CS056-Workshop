
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

    <h1>Edit Student</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name', $student->name) }}" required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email', $student->email) }}" required>
        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" required>
        <br><br>

        <label>Address:</label>
        <input type="text" name="address" value="{{ old('address', $student->address) }}">
        <br><br>

        <label>Date of Birth:</label>
        <input type="date" name="date_of_birth"
            value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}">
        <br><br>

        <button type="submit">Update Student</button>
    </form>

    <br>

    <a href="{{ route('students.index') }}">Back to Student List</a>

</body>
</html>
