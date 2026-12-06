<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>welcome to the admin dashboard</h1>
    <hr>
    <h3>admin information</h3>
    <p>
        admin ID: {{ $admin->id }}<br>
    </p>
    <p>
        admin name: {{ $admin->name }}<br>
    </p>
    <p>
        admin email: {{ $admin->email }}<br>
    </p>
    <hr>
    <h3>Course groups and times</h3>
    <p><a href="{{ route('admin.groups.index') }}">+ Add groups to courses</a></p>
    <table>
        <tr>
            <th>Course</th>
            <th>Groups</th>
            <th>Action</th>
        </tr>
        @forelse($courses as $course)
            <tr>
                <td><strong>{{ $course->course_name }}</strong> ({{ $course->course_code }})</td>
                <td>
                    @forelse($course->groups as $group)
                        <div>Group {{ $group->name }}: {{ $group->daysText() }} &middot; {{ $group->start() }}-{{ $group->end() }}</div>
                    @empty
                        <span style="color:#999;">No groups yet</span>
                    @endforelse
                </td>
                <td><a href="{{ route('admin.groups.index', ['course' => $course->id]) }}">Manage groups</a></td>
            </tr>
        @empty
            <tr><td colspan="3">No courses yet</td></tr>
        @endforelse
    </table>
    <hr>
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>