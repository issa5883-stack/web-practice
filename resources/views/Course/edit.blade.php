<html>
<head>
    <title>edit course</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('partials.nav', ['area' => 'admin'])

    <h1>edit course</h1>

    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('course.update', $course->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>course name</label><br>
        <input type="text" name="course_name" value="{{ old('course_name', $course->course_name) }}"><br><br>

        <label>course code</label><br>
        <input type="text" name="course_code" value="{{ old('course_code', $course->course_code) }}"><br><br>

        <label>course description</label><br>
        <input type="text" name="course_description" value="{{ old('course_description', $course->course_description) }}"><br><br>

        <label>course semester</label><br>
        <input type="number" name="course_semester" value="{{ old('course_semester', $course->course_semester) }}"><br><br>

        <label>
            <input type="hidden" name="prerequisite" value="0">
            <input type="checkbox" name="prerequisite" value="1" {{ old('prerequisite', $course->prerequisite) ? 'checked' : '' }}>
            has prerequisite
        </label>
        <br><br>

        <label>current PDF</label><br>
        @if($course->pdf)
            <a href="{{ asset('storage/' . $course->pdf) }}" target="_blank">View current PDF</a>
        @else
            <span style="color:#999;">No PDF</span>
        @endif
        <br><br>

        <label>new PDF (optional)</label><br>
        <input type="file" name="pdf" accept="application/pdf"><br><br>

        <button type="submit">update</button>
        <a href="{{ route('course.index') }}">back</a>
    </form>
</body>
</html>