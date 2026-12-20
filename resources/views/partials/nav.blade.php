{{-- Shared menu. Use: @include('partials.nav', ['area' => 'admin']), 'student' or 'public' --}}
@php
    // label => [route to open, route names where the link is highlighted]
    $links = match ($area) {
        'admin' => [
            'Dashboard'   => ['admin.dashboard', 'admin.dashboard'],
            'Students'    => ['students.index', 'students.*'],
            'Courses'     => ['course.index', 'course.*'],
            'Enrollments' => ['enrollments.index', 'enrollments.*'],
            'Groups'      => ['admin.groups.index', 'admin.groups.*'],
            'Grades'      => ['admin.grades.index', 'admin.grades.*'],
        ],
        'student' => [
            'My courses' => ['my-courses.index', 'my-courses.*'],
            'My results' => ['my-results', 'my-results'],
        ],
        'public' => [
            ...(auth()->check() ? ['Home' => ['home', 'home']] : ['Sign in' => ['login', 'login']]),
            'Users'        => ['users.index', 'users.*'],
            'Prayer times' => ['prayer', 'prayer'],
            // Admin sees the admin link only, student sees the student link only, a visitor sees both logins
            ...match (true) {
                session()->has('admin_id')         => ['Admin area' => ['admin.dashboard', 'admin.dashboard']],
                session()->has('student_login_id') => ['Student area' => ['my-courses.index', 'my-courses.*']],
                default => [
                    'Student login' => ['student.login', 'student.login'],
                    'Admin login'   => ['admin.login', 'admin.login'],
                ],
            },
        ],
    };
    $logout = ['admin' => 'admin.logout', 'student' => 'student.logout', 'public' => auth()->check() ? 'logout' : null][$area];
@endphp
<nav class="main-nav" aria-label="Main menu">
    @foreach($links as $label => [$route, $pattern])
        <a href="{{ route($route) }}" @if(request()->routeIs($pattern)) class="active" aria-current="page" @endif>{{ $label }}</a>
    @endforeach
    @if($logout)
        <form action="{{ route($logout) }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endif
</nav>
