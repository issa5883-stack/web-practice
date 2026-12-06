<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h1>Hello, {{ auth()->user()->name }}</h1>
    <p>You are logged in.</p>

    <ul>
        <li>Name: {{ auth()->user()->name }}</li>
        <li>Email: {{ auth()->user()->email }}</li>
    </ul>

    <p><a href="{{ route('student.login') }}">Student login (my courses &amp; groups)</a></p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>
