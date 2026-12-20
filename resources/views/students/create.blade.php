<html>
<head>
    <title>add student</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('partials.nav', ['area' => 'admin'])

    <h2>add new student</h2>

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/students" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Student ID:</label>
        <input type="text" name="student_id" value="{{ old('student_id') }}" required>
        <br><br>

        <label>Student Name:</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <br><br>

        <label>College:</label>
        <input type="text" name="college" value="{{ old('college') }}" required>
        <br><br>

        <label>student Image:</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit">save student</button>
    </form>
</body>
</html>