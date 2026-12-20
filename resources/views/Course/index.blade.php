<html>
<head>
    <title>courses</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('partials.nav', ['area' => 'admin'])

    <h1>course list</h1>
    <h2>search course</h2>

    <form action="{{ route('course.index') }}" method="GET">
        <input type="text" name="search" placeholder="Enter course name" value="{{ request('search') }}">
        <button type="submit">search</button>
        <a href="{{ route('course.index') }}">Reset</a>
    </form>

    <a href="{{ route('course.create') }}">add new course</a>
    <br><br>

    <table border="1">
        <tr>
            <th>course name</th>
            <th>course code</th>
            <th>course description</th>
            <th>course semester</th>
            <th>prerequisite</th>
            <th>PDF</th>
            <th>actions</th>
        </tr>
        @foreach($courses as $course)
        <tr>
            <td>{{ $course->course_name }}</td>
            <td>{{ $course->course_code }}</td>
            <td>{{ $course->course_description }}</td>
            <td>{{ $course->course_semester }}</td>
            <td>{{ $course->prerequisite ? 'Yes' : 'No' }}</td>
            <td style="text-align:center; vertical-align:middle;">
                @if($course->pdf)
                    <a href="{{ asset('storage/' . $course->pdf) }}" target="_blank">View PDF</a>
                @else
                    <span style="color:#999;">No PDF</span>
                @endif
            </td>
            <td>
                <form action="{{ route('course.destroy', $course->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
                <a href="{{ route('course.edit', $course->id) }}">Edit</a>
                <a href="{{ route('admin.groups.index', ['course' => $course->id]) }}">Groups</a>
                <a href="{{ route('admin.grades.index', ['course' => $course->id]) }}">Grades</a>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>