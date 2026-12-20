<html>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

<body>
    @include('partials.nav', ['area' => 'public'])

    <h2>Users List from API</h2>
    @if(isset($error))
        <p>{{ $error }}</p>
    @endif
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Username</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user['id'] }}</td>
                    <td>{{ $user['name'] }}</td>
                    <td>{{ $user['username'] }}</td>
                    <td>{{ $user['email'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>