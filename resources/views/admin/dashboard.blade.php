<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('partials.nav', ['area' => 'admin'])

    <h1>welcome to the admin dashboard</h1>
    @if(session('error'))
        <ul style="color: red;"><li>{{ session('error') }}</li></ul>
    @endif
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
                <td><a href="{{ route('admin.groups.index', ['course' => $course->id]) }}">Groups</a> <a href="{{ route('admin.grades.index', ['course' => $course->id]) }}">Grades</a></td>
            </tr>
        @empty
            <tr><td colspan="3">No courses yet</td></tr>
        @endforelse
    </table>
</body>
</html>