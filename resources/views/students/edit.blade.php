
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

    <h1>Edit Student</h1>

    <a href="{{ route('students.index') }}">Back to Students</a>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.update', $student->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div>
            <label>Name:</label>
            <input type="text" name="name"
                   value="{{ old('name', $student->name) }}" required>
        </div>

        <br>

        <div>
            <label>Email:</label>
            <input type="email" name="email"
                   value="{{ old('email', $student->email) }}" required>
        </div>

        <br>

        <div>
            <label>Phone:</label>
            <input type="text" name="phone"
                   value="{{ old('phone', $student->phone) }}" required>
        </div>

        <br>

        <div>
            <label>Course:</label>
            <input type="text" name="course"
                   value="{{ old('course', $student->course) }}" required>
        </div>

        <br>

        <button type="submit">Update Student</button>

    </form>

</body>
</html>
