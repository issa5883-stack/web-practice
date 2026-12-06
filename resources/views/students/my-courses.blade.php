<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .top-bar { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
        .top-bar h1 { margin-bottom: 0; }
        .summary { color: var(--muted); margin: 8px 0 24px; }

        .alert-error {
            background: #fef2f2; border: 1px solid #fecaca; border-left: 4px solid var(--danger);
            color: var(--danger-dark); padding: 12px 16px; border-radius: var(--radius);
        }

        .section-title { font-size: 20px; color: var(--text); margin: 32px 0 12px; }
        .empty { color: var(--muted); font-style: italic; }

        /* Courses & groups table */
        .groups-table td.course-cell { background: #fff; border-right: 1px solid var(--border); vertical-align: top; }
        .course-name { font-weight: 600; text-transform: capitalize; display: block; }
        .course-code { color: var(--muted); font-size: 13px; }
        .group-name { font-weight: 700; }

        tr.is-chosen td:not(.course-cell) { background: #f0fdf4; }
        tr.is-conflict td:not(.course-cell) { background: #fef2f2; color: var(--muted); }

        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 13px; font-weight: 600; white-space: nowrap; }
        .badge-ok { background: #dcfce7; color: #166534; }
        .badge-wait { background: #fef3c7; color: #92400e; }
        .badge-conflict { background: #fee2e2; color: var(--danger-dark); }
        .conflict-note { display: block; font-size: 12px; color: var(--danger-dark); margin-top: 4px; }

        td button.choose { background: var(--primary); }
        td button.choose:hover { background: var(--primary-dark); }
    </style>
</head>
<body>
    <div class="top-bar">
        <h1>My Courses - {{ $student->name }}</h1>
        <form action="{{ route('student.logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
    <p class="summary">
        Student ID: {{ $student->student_id }} &middot;
        Groups chosen: <strong>{{ count($chosen) }} / {{ $courses->count() }}</strong> courses
    </p>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p class="alert-error">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    {{-- ===== Weekly schedule of the chosen groups ===== --}}
    <h2 class="section-title">My weekly schedule</h2>
    @if($schedule->isEmpty())
        <p class="empty">You have not chosen any group yet. Choose a group for each course below.</p>
    @else
        <table>
            <tr>
                <th>Day</th>
                <th>Time</th>
                <th>Course</th>
                <th>Group</th>
            </tr>
            @foreach($schedule as $row)
                @php $group = $row['group']; @endphp
                <tr>
                    <td>{{ $row['day'] }}</td>
                    <td>{{ $group->start() }} - {{ $group->end() }}</td>
                    <td>{{ $group->course->course_name }}</td>
                    <td>Group {{ $group->name }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    {{-- ===== Courses and their groups ===== --}}
    <h2 class="section-title">Choose a group for each course</h2>

    @if($courses->isEmpty())
        <p class="empty">You are not enrolled in any course.</p>
    @else
        <table class="groups-table">
            <tr>
                <th>Course</th>
                <th>Group</th>
                <th>Day</th>
                <th>Time</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            @foreach($courses as $course)
                @php
                    $myGroup = $chosen[$course->id] ?? null;
                    $rows = max($course->groups->count(), 1);
                @endphp

                @if($course->groups->isEmpty())
                    <tr>
                        <td class="course-cell">
                            <span class="course-name">{{ $course->course_name }}</span>
                            <span class="course-code">{{ $course->course_code }}</span>
                        </td>
                        <td colspan="5" class="empty">No groups have been added for this course yet.</td>
                    </tr>
                @endif

                @foreach($course->groups as $group)
                    @php
                        $isChosen = $myGroup && $myGroup->id === $group->id;
                        $conflict = $conflicts[$group->id] ?? null;
                    @endphp
                    <tr class="{{ $isChosen ? 'is-chosen' : ($conflict ? 'is-conflict' : '') }}">
                        @if($loop->first)
                            <td class="course-cell" rowspan="{{ $rows }}">
                                <span class="course-name">{{ $course->course_name }}</span>
                                <span class="course-code">{{ $course->course_code }}</span>
                            </td>
                        @endif

                        <td class="group-name">Group {{ $group->name }}</td>
                        <td>{{ $group->daysText() }}</td>
                        <td>{{ $group->start() }} - {{ $group->end() }}</td>

                        <td>
                            @if($isChosen)
                                <span class="badge badge-ok">&#10003; Your group</span>
                            @elseif($conflict)
                                <span class="badge badge-conflict">&#10007; Time conflict</span>
                                <span class="conflict-note">on {{ implode(', ', $group->sharedDays($conflict)) }}</span>
                                <span class="conflict-note">
                                    with {{ $conflict->course->course_name }} (Group {{ $conflict->name }},
                                    {{ $conflict->daysText() }} {{ $conflict->start() }}-{{ $conflict->end() }})
                                </span>
                            @else
                                <span class="badge badge-wait">Available</span>
                            @endif
                        </td>

                        <td>
                            @if(! $isChosen && ! $conflict)
                                <form action="{{ route('my-courses.choose', $course) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="course_group_id" value="{{ $group->id }}">
                                    <button type="submit" class="choose">{{ $myGroup ? 'Change' : 'Choose' }}</button>
                                </form>
                            @else
                                &mdash;
                            @endif
                        </td>
                    </tr>
                @endforeach
            @endforeach
        </table>
    @endif
</body>
</html>
