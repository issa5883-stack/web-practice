<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class PrayerController extends Controller
{
    private array $cities = [
        'Tripoli'  => 'طرابلس',
        'Benghazi' => 'بنغازي',
        'Misrata'  => 'مصراتة',
        'Sabha'    => 'سبها',
        'Zawiya'   => 'الزاوية',
    ];

    private array $names = [
        'Fajr'    => 'الفجر',
        'Sunrise' => 'الشروق',
        'Dhuhr'   => 'الظهر',
        'Asr'     => 'العصر',
        'Maghrib' => 'المغرب',
        'Isha'    => 'العشاء',
    ];

    public function index(Request $request)
    {
        // المدينة المختارة (افتراضياً طرابلس)
        $city = $request->query('city', 'Tripoli');
        if (! array_key_exists($city, $this->cities)) {
            $city = 'Tripoli';
        }

        $now = Carbon::now('Africa/Tripoli');

        // نخزن النتيجة يوماً كاملاً حتى لا نطلب الـ API كل مرة
        $cacheKey = "prayer_{$city}_" . $now->toDateString();

        $data = Cache::remember($cacheKey, now()->addDay(), function () use ($city) {
            $response = Http::timeout(10)->get('https://api.aladhan.com/v1/timingsByCity', [
                'city'    => $city,
                'country' => 'Libya',
                'method'  => 3,
            ]);

            return $response->successful() ? $response->json('data') : null;
        });

        if (! $data) {
            return view('prayer', [
                'error'  => 'تعذر جلب المواقيت، حاول لاحقاً',
                'cities' => $this->cities,
                'city'   => $city,
            ]);
        }

        // تجهيز الأوقات
        $times = [];
        foreach ($this->names as $key => $arName) {
            $times[$key] = [
                'name' => $arName,
                'time' => substr($data['timings'][$key], 0, 5),
            ];
        }

        // معرفة الصلاة القادمة
        $next = 'Fajr';
        foreach ($times as $key => $t) {
            if ($key === 'Sunrise') continue;
            $prayerTime = Carbon::createFromFormat('H:i', $t['time'], 'Africa/Tripoli');
            if ($prayerTime->greaterThan($now)) {
                $next = $key;
                break;
            }
        }

        $hijri = $data['date']['hijri'];

        return view('prayer', [
            'times'     => $times,
            'next'      => $next,
            'cities'    => $this->cities,
            'city'      => $city,
            'gregorian' => $data['date']['readable'],
            'hijri'     => "{$hijri['day']} {$hijri['month']['ar']} {$hijri['year']}هـ",
        ]);
    }
}