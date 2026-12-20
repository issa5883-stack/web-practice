<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Form</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
</head>
<body>
    @include('partials.nav', ['area' => 'admin'])

    <div class="container mt-5">
        <h1>Enrollment Form</h1>

        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        <form action="{{ route('enrollments.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="course_id">Course</label>
                <select name="course_id" id="course_id" required>
                    <option value="">Select a course</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->course_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <p>Students</p>
                @foreach($students as $student)
                    <label>
                        <input type="checkbox" name="student_ids[]" value="{{ $student->id }}">
                        {{ $student->name }}
                    </label>
                    <br>
                @endforeach
            </div>

            <button type="submit">Enroll</button>
        </form>
    </div>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
