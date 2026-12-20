@php use App\Models\Enrollment; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grades</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .grade-input { min-width: 90px; }
        .grade-input.invalid { border-color: var(--danger); }
        .grade-error { display: block; font-size: 12px; color: var(--danger-dark); margin-top: 4px; }
        .total { font-weight: 700; }
        .empty { color: var(--muted); font-style: italic; }
        .save { margin-top: 16px; }
    </style>
</head>
<body>
    @include('partials.nav', ['area' => 'admin'])

    <h1>Student Grades</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul style="color: red;">
            <li>Grades were not saved. Please fix the errors below.</li>
        </ul>
    @endif

    <form action="{{ route('admin.grades.index') }}" method="GET">
        <label for="course">Course:</label>
        <select name="course" id="course" required onchange="if (this.value) this.form.submit()">
            <option value="">-- Select a course --</option>
            @foreach($courses as $c)
                <option value="{{ $c->id }}" @selected($course && $course->id === $c->id)>
                    {{ $c->course_name }} ({{ $c->course_code }})
                </option>
            @endforeach
        </select>
        <button type="submit">Show</button>
    </form>

    @if(! $course)
        <p class="empty">Choose a course to enter its grades.</p>
    @elseif($students->isEmpty())
        <p class="empty">No students are enrolled in this course.</p>
    @else
        <form action="{{ route('admin.grades.update', $course) }}" method="POST">
            @csrf
            @method('PUT')
            <table>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Group</th>
                    <th>Midterm / {{ Enrollment::MIDTERM_MAX }}</th>
                    <th>Final / {{ Enrollment::FINAL_MAX }}</th>
                    <th>Total / {{ Enrollment::MIDTERM_MAX + Enrollment::FINAL_MAX }}</th>
                </tr>
                @foreach($students as $student)
                    <tr class="grade-row">
                        <td>{{ $student->student_id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $course->groups->firstWhere('id', $student->pivot->course_group_id)?->name ?? '—' }}</td>
                        @foreach(['midterm' => Enrollment::MIDTERM_MAX, 'final' => Enrollment::FINAL_MAX] as $field => $max)
                            @php $key = "grades.{$student->id}.{$field}"; @endphp
                            <td>
                                <input type="number" name="grades[{{ $student->id }}][{{ $field }}]"
                                       class="grade-input {{ $errors->has($key) ? 'invalid' : '' }}"
                                       min="0" max="{{ $max }}" step="0.01"
                                       value="{{ old($key, $student->pivot->$field) }}"
                                       aria-label="{{ ucfirst($field) }} of {{ $student->name }}">
                                @error($key)
                                    <span class="grade-error">{{ $message }}</span>
                                @enderror
                            </td>
                        @endforeach
                        <td class="total">{{ $student->pivot->total() ?? '—' }}</td>
                    </tr>
                @endforeach
            </table>
            <button type="submit" class="save">Save grades</button>
        </form>

        {{-- Show the total while typing (the server checks the grades again on save) --}}
        <script>
            document.querySelectorAll('.grade-row').forEach(function (row) {
                const inputs = [...row.querySelectorAll('.grade-input')];
                const update = function () {
                    const ready = inputs.every(i => i.value !== '' && i.validity.valid);
                    row.querySelector('.total').textContent = ready
                        ? Number(inputs.reduce((sum, i) => sum + Number(i.value), 0).toFixed(2))
                        : '—';
                };
                inputs.forEach(i => i.addEventListener('input', update));
                update();
            });
        </script>
    @endif
</body>
</html>
