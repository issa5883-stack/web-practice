@php use App\Models\Enrollment; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Results</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .summary, .empty { color: var(--muted); }
        .total { font-weight: 700; }
    </style>
</head>
<body>
    @include('partials.nav', ['area' => 'student'])

    <h1>My Results - {{ $student->name }}</h1>
    <p class="summary">Student ID: {{ $student->student_id }}</p>

    <table>
        <tr>
            <th>Course</th>
            <th>Group</th>
            <th>Midterm / {{ Enrollment::MIDTERM_MAX }}</th>
            <th>Final / {{ Enrollment::FINAL_MAX }}</th>
            <th>Total / {{ Enrollment::MIDTERM_MAX + Enrollment::FINAL_MAX }}</th>
        </tr>
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->course_name }} ({{ $course->course_code }})</td>
                <td>{{ $course->groups->firstWhere('id', $course->pivot->course_group_id)?->name ?? '—' }}</td>
                <td>{{ $course->pivot->midterm ?? '—' }}</td>
                <td>{{ $course->pivot->final ?? '—' }}</td>
                <td class="total">{{ $course->pivot->total() ?? '—' }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty">You are not enrolled in any course.</td></tr>
        @endforelse
    </table>
</body>
</html>
