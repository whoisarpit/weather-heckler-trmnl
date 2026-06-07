@php
    $place = 'Your City';
    $timezone = 'UTC';

    $current = \Illuminate\Support\Arr::get($data, 'current', []);
    $daily = \Illuminate\Support\Arr::get($data, 'daily', []);

    $temp = round((float) \Illuminate\Support\Arr::get($current, 'temperature_2m', 0), 1);
    $feels = round((float) \Illuminate\Support\Arr::get($current, 'apparent_temperature', $temp), 1);
    $humidity = (int) \Illuminate\Support\Arr::get($current, 'relative_humidity_2m', 0);
    $wind = round((float) \Illuminate\Support\Arr::get($current, 'wind_speed_10m', 0), 1);
    $hi = round((float) \Illuminate\Support\Arr::get($daily, 'temperature_2m_max.0', $temp), 1);
    $lo = round((float) \Illuminate\Support\Arr::get($daily, 'temperature_2m_min.0', $temp), 1);
    $hiDisplay = (int) round($hi);
    $loDisplay = (int) round($lo);
    $rainChance = (int) \Illuminate\Support\Arr::get($daily, 'precipitation_probability_max.0', 0);
    $delta = $feels - $temp;

    $line = match (true) {
        $feels >= 34 && $rainChance >= 70 => 'The sky is making threats. The air is soup.',
        $feels >= 35 => 'Outside is preheated. Stay slippery.',
        $rainChance >= 80 => 'The sky is making threats. The air is soup.',
        $rainChance >= 55 => 'Rain may show up. Dress suspiciously.',
        $humidity >= 82 => 'The humidity is clingy. Very clingy.',
        $delta >= 3 => 'The thermometer is lowballing the suffering.',
        $wind >= 20 => 'Breezy enough to blame your hair. Not enough to cancel plans.',
        default => 'Weather is behaving. Suspicious, but useful.',
    };

    $updatedAt = now($timezone)->format('g:i A');
@endphp

<x-trmnl::view>
    <style>
        .weather-heckler {
            box-sizing: border-box;
            width: 100%;
            height: var(--screen-h, 670px);
            min-height: 0;
            padding: 31px 40px 30px;
            color: #000;
            background: #fff;
            font-family: Arial, Helvetica, sans-serif;
            position: relative;
            overflow: hidden;
        }

        .weather-heckler * {
            box-sizing: border-box;
        }

        .weather-heckler-topline {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 18px;
            font-size: 24px;
            line-height: 1;
            font-weight: 700;
        }

        .weather-heckler-updated {
            font-size: 18px;
            font-weight: 700;
            color: #565656;
            text-align: right;
            white-space: nowrap;
        }

        .weather-heckler-verdict {
            max-width: 720px;
            margin: 14px 0 0;
            font-size: 58px;
            line-height: 0.97;
            font-weight: 900;
            letter-spacing: 0;
        }

        .weather-heckler-evidence {
            position: absolute;
            left: 40px;
            right: 40px;
            bottom: 31px;
            display: grid;
            grid-template-columns:
                minmax(245px, 1.06fr)
                minmax(130px, 0.56fr)
                minmax(112px, 0.44fr)
                minmax(112px, 0.44fr);
            column-gap: 30px;
            align-items: stretch;
            border-top: 3px solid #000;
            padding-top: 24px;
        }

        .weather-heckler-cell {
            min-width: 0;
            min-height: 93px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            gap: 10px;
        }

        .weather-heckler-value {
            line-height: 0.88;
            font-weight: 900;
            white-space: nowrap;
        }

        .weather-heckler-value--primary {
            font-size: 82px;
        }

        .weather-heckler-value--secondary {
            font-size: 35px;
        }

        .weather-heckler-label {
            font-size: 20px;
            line-height: 1;
            font-weight: 800;
            color: #555;
            white-space: nowrap;
        }
    </style>

    <div class="weather-heckler">
        <div>
            <div class="weather-heckler-topline">
                <div>{{ $place }}</div>
                <div class="weather-heckler-updated">updated {{ $updatedAt }}</div>
            </div>

            <div class="weather-heckler-verdict">{{ $line }}</div>
        </div>

        <div class="weather-heckler-evidence">
            <div class="weather-heckler-cell">
                <div class="weather-heckler-value weather-heckler-value--primary">{{ $feels }}&deg;</div>
                <div class="weather-heckler-label">feels like / actual {{ $temp }}&deg;C</div>
            </div>

            <div class="weather-heckler-cell">
                <div class="weather-heckler-value weather-heckler-value--secondary">
                    {{ $hiDisplay }}&deg; / {{ $loDisplay }}&deg;
                </div>
                <div class="weather-heckler-label">high / low</div>
            </div>

            <div class="weather-heckler-cell">
                <div class="weather-heckler-value weather-heckler-value--secondary">{{ $humidity }}%</div>
                <div class="weather-heckler-label">humidity</div>
            </div>

            <div class="weather-heckler-cell">
                <div class="weather-heckler-value weather-heckler-value--secondary">{{ $rainChance }}%</div>
                <div class="weather-heckler-label">rain odds</div>
            </div>
        </div>
    </div>
</x-trmnl::view>
