<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Groups</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .group-form { max-width: 560px; }
        .step { margin-bottom: 22px; }
        .step-title { display: flex; align-items: center; gap: 10px; font-weight: 600; margin-bottom: 8px; }
        .step-num { width: 26px; height: 26px; border-radius: 50%; background: var(--primary); color: #fff;
                    display: inline-flex; align-items: center; justify-content: center; font-size: 14px; }
        .group-form select { width: 100%; }
        .days { display: flex; gap: 8px; flex-wrap: wrap; }
        .day-option { display: inline-flex; align-items: center; gap: 6px; border: 1px solid var(--border);
                      border-radius: 999px; padding: 6px 14px; cursor: pointer; user-select: none; }
        .day-option:has(input:checked) { border-color: var(--primary); background: #eff6ff; color: var(--primary-dark); font-weight: 600; }
        .times { display: flex; gap: 16px; }
        .times label { display: flex; flex-direction: column; gap: 4px; font-size: 14px; color: var(--muted); }
        .group-name { width: 100px; text-transform: uppercase; }
        .empty { color: var(--muted); font-style: italic; }
    </style>
</head>
<body>
    <h1>Course Groups</h1>
    <p><a href="{{ route('admin.dashboard') }}">&larr; Dashboard</a></p>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.groups.store') }}" method="POST" class="group-form">
        @csrf

        {{-- 1. Course --}}
        <div class="step">
            <div class="step-title"><span class="step-num">1</span> Choose the course</div>
            <select name="course_id" required>
                <option value="">-- Select a course --</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" @selected((string) $selectedCourse === (string) $course->id)>
                        {{ $course->course_name }} ({{ $course->course_code }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- 2. Days --}}
        <div class="step">
            <div class="step-title"><span class="step-num">2</span> Choose the days</div>
            <div class="days">
                @foreach($days as $day)
                    <label class="day-option">
                        <input type="checkbox" name="days[]" value="{{ $day }}" @checked(in_array($day, old('days', [])))>
                        {{ $day }}
                    </label>
                @endforeach
            </div>
        </div>

        {{-- 3. Time --}}
        <div class="step">
            <div class="step-title"><span class="step-num">3</span> Write the time</div>
            <div class="times">
                <label>From <input type="time" name="start_time" value="{{ old('start_time') }}" required></label>
                <label>To <input type="time" name="end_time" value="{{ old('end_time') }}" required></label>
            </div>
        </div>

        {{-- 4. Group --}}
        <div class="step">
            <div class="step-title"><span class="step-num">4</span> Write the group</div>
            <input type="text" name="name" class="group-name" value="{{ old('name') }}" placeholder="A" maxlength="5" required>
        </div>

        <button type="submit">Save group</button>
    </form>

    <hr>

    <h2>All groups</h2>
    <table>
        <tr>
            <th>Course</th>
            <th>Group</th>
            <th>Days</th>
            <th>Time</th>
            <th>Action</th>
        </tr>
        @php $hasGroups = false; @endphp
        @foreach($courses as $course)
            @foreach($course->groups as $group)
                @php $hasGroups = true; @endphp
                <tr>
                    <td>{{ $course->course_name }}</td>
                    <td><strong>{{ $group->name }}</strong></td>
                    <td>{{ $group->daysText() }}</td>
                    <td>{{ $group->start() }} - {{ $group->end() }}</td>
                    <td>
                        <form action="{{ route('admin.groups.destroy', $group) }}" method="POST"
                              onsubmit="return confirm('Delete group {{ $group->name }} of {{ $course->course_name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        @endforeach
        @unless($hasGroups)
            <tr><td colspan="5" class="empty">No groups yet.</td></tr>
        @endunless
    </table>
</body>
</html>
