
<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
</head>
<body>

    <h1>Student Management System</h1>

    <a href="{{ route('students.create') }}">
        Add New Student
    </a>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if (session('error'))
    <p style="color: red;">
        {{ session('error') }}
    </p>
    @endif

    <h2>Student List</h2>

    <form action="{{ route('students.index') }}" method="GET">
        <input
            type="text"
            name="search"
            placeholder="Search by name or email"
            value="{{ request('search') }}"
        >

        <button type="submit">Search</button>
        <a href="{{ route('students.index') }}">Clear</a>
    </form>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>{{ $student->course }}</td>

                    <td>
                        <a href="{{ route('students.show', $student->id) }}">
                            View
                        </a>

                        <a href="{{ route('students.edit', $student->id) }}">
                            Edit
                        </a>

                        
<form action="{{ route('students.destroy', $student->id) }}"
      method="POST"
      onsubmit="return confirm('Are you sure you want to delete this student?');">

    @csrf
    @method('DELETE')

    <button type="submit">Delete</button>

</form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
