<html>
<head>
    <title>student</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('partials.nav', ['area' => 'admin'])

    <h1>Student list</h1>
    <h2>search students</h2>
    
    <form action="{{route('students.index') }}" method="GET">

        <input type="text"
        name="search"
        placeholder="Enter student name"
        value="{{request('search')}}">
        <button type="submit">search</button>
        <a href="{{route('students.index')}}">Reset</a>
    </form>

    <a href="/students/create">add new student</a>
    <br><br>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Student ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>College</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
@foreach($students as $student)
    <tr>
        <td>{{ $student->id }}</td>
        <td>{{ $student->student_id }}</td>
        <td>{{ $student->name }}</td>
        <td>{{ $student->email }}</td>
        <td>{{ $student->college }}</td>
        <td style="text-align:center; vertical-align:middle;">
            @if($student->image)
                <img src="{{ asset('storage/' . $student->image) }}"
                     alt="Student Image"
                     style="width:70px; height:70px; object-fit:cover; border-radius:6px; display:block; margin:auto;">
            @else
                <span style="color:#999;">No image</span>
            @endif
        </td>
        <td style="text-align:center; vertical-align:middle;">
            <a href="{{ route('students.edit', $student->id) }}">Edit</a>
            <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
@endforeach
    </table>
</body>
</html>