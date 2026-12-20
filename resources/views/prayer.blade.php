<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مواقيت الصلاة</title>
    <style>
        body {
            font-family: Tahoma, sans-serif;
            background: linear-gradient(135deg, #0f4c3a, #1a7a5c);
            min-height: 100vh; margin: 0;
            display: flex; flex-direction: column; align-items: center;
        }
        /* Main menu in the colors of this page */
        .main-nav {
            direction: ltr; width: 100%; box-sizing: border-box; padding: 12px 20px; background: #fff;
            display: flex; flex-wrap: wrap; align-items: center; gap: 6px;
        }
        .main-nav a { padding: 8px 14px; border-radius: 8px; color: #0f4c3a; text-decoration: none; }
        .main-nav a:hover { background: #e8f3ef; }
        .main-nav a.active { background: #0f4c3a; color: #fff; }
        .main-nav form { margin: 0 0 0 auto; }
        .main-nav button { padding: 8px 14px; border: 0; background: none; color: #c00; font: inherit; cursor: pointer; }
        .container {
            background: #fff; padding: 30px; border-radius: 16px; margin: auto;
            width: 350px; text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,.3);
        }
        h1 { color: #0f4c3a; }
        select { padding: 8px 16px; font-size: 16px; border-radius: 8px; }
        .date { color: #666; }
        .next { background: #fff4d6; padding: 10px; border-radius: 8px; font-weight: bold; color: #a06b00; }
        .prayer { display: flex; justify-content: space-between; padding: 12px; border-bottom: 1px solid #eee; font-size: 18px; }
        .prayer.active { background: #0f4c3a; color: #fff; border-radius: 8px; }
        .error { color: #c00; }
    </style>
</head>
<body>
    @include('partials.nav', ['area' => 'public'])
<div class="container">
    <h1>🕌 مواقيت الصلاة</h1>

    <form method="GET" action="{{ route('prayer') }}">
        <select name="city" onchange="this.form.submit()">
            @foreach ($cities as $key => $arName)
                <option value="{{ $key }}" @selected($key === $city)>{{ $arName }}</option>
            @endforeach
        </select>
    </form>

    @isset($error)
        <p class="error">{{ $error }}</p>
    @else
        <p class="date">{{ $gregorian }} | {{ $hijri }}</p>

        <p class="next">
            الصلاة القادمة: {{ $times[$next]['name'] }} - {{ $times[$next]['time'] }}
        </p>

        @foreach ($times as $key => $t)
            <div class="prayer {{ $key === $next ? 'active' : '' }}">
                <span>{{ $t['name'] }}</span>
                <span>{{ $t['time'] }}</span>
            </div>
        @endforeach
    @endisset
</div>
</body>
</html>