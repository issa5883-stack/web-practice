<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollments</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('partials.nav', ['area' => 'admin'])

    <h1>Enrollments</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    {{-- Enroll students in a course --}}
    <form action="{{ route('enrollments.store') }}" method="POST">
        @csrf

        <label for="course_id">Course:</label>
        <select name="course_id" id="course_id" required>
            <option value="">Select a course</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}">{{ $course->course_name }}</option>
            @endforeach
        </select>

        <p>Students:</p>
        @foreach($students as $student)
            <label>
                <input type="checkbox" name="student_ids[]" value="{{ $student->id }}">
                {{ $student->name }}
            </label>
            <br>
        @endforeach

        <br>
        <button type="submit">Enroll</button>
    </form>

    <hr>

    {{-- Courses and their enrolled students --}}
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Course</th>
                <th>Students</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->course_name }}</td>
                    <td>
                        @forelse($course->students as $student)
                            {{ $student->name }}@if(!$loop->last), @endif
                        @empty
                            No students
                        @endforelse
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">No courses yet</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
