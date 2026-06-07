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

    $weatherCode = (int) \Illuminate\Support\Arr::get($current, 'weather_code', 0);
    $scenario = match (true) {
        in_array($weatherCode, [95, 96, 99], true) => 'storm',
        in_array($weatherCode, [71, 73, 75, 77, 85, 86], true) || $temp <= 1 => 'snow_or_ice',
        in_array($weatherCode, [45, 48], true) => 'fog_or_haze',
        in_array($weatherCode, [65, 67, 80, 81, 82], true) || $rainChance >= 85 => 'heavy_rain',
        $feels >= 34 && $rainChance >= 70 => 'hot_humid_rain',
        $feels >= 35 => 'extreme_heat',
        in_array($weatherCode, [51, 53, 55, 56, 57], true) => 'drizzle',
        in_array($weatherCode, [61, 63, 66], true) || $rainChance >= 55 => 'rain_likely',
        $humidity >= 82 => 'humid',
        $delta >= 3 => 'feels_hotter',
        $wind >= 20 => 'windy',
        $temp <= 8 => 'cold',
        in_array($weatherCode, [2, 3], true) => 'cloudy',
        $weatherCode === 0 => 'clear',
        default => 'pleasant',
    };

    $heckles = [
        'storm' => [
            'Expect exciting natural light shows.',
            'Thunder, lightning, and a bit of a breeze.',
            'Secure all loose objects now, please.',
            'Nature is putting on a dramatic show.',
            'Power may blink. Plans should not.',
            'Bring patience. Weather brought theatrics.',
            'The sky is feeling particularly dramatic.',
            'Hold onto your hats and your hopes.',
            'It\'s a really good day for indoor activities.',
            'The weather decided to go full drama.',
            'Get ready for some serious weather.',
            'Strong winds and big clouds are here.',
            'Weather\'s making a statement today.',
            'Outdoor plans? Consider rescheduling.',
            'It\'s a bit wild out there, stay safe.',
            'Nature\'s having a loud conversation.',
            'High winds and heavy precipitation.',
            'Today\'s forecast: adventure, indoors.',
            'The sky is really showing off its power.',
            'Prepare for loud weather and poor choices.',
        ],
        'heavy_rain' => [
            'Your outdoor plans are now officially indoors.',
            'Perhaps consider building an indoor pool.',
            'The sky is currently weeping profusely.',
            'A good day for puddles, not dry shoes.',
            'Do not trust shoes with ventilation today.',
            'Your car will get a complimentary wash.',
            'The plants are loving this, you might not.',
            'Expect visibility to be quite limited.',
            'It\'s not just raining, it\'s really raining.',
            'Nature\'s trying to clean the whole town.',
            'Remember to bring a towel, or maybe even ten.',
            'Puddles are developing rapidly outside.',
            'This is excellent weather for staying in.',
            'Prepare for wet socks and soggy spirits.',
            'The sky is having a good cry today.',
            'Get ready for a thorough drenching.',
            'Waterproof everything you care about.',
            'The sidewalks are now small rivers.',
            'Hope you like the sound of drumming rain.',
            'Looks like another excellent indoor day, again.',
        ],
        'rain_likely' => [
            'Don\'t forget your umbrella. Just in case.',
            'The sky is making promises about water.',
            'A slight chance of getting wonderfully wet.',
            'Keep an eye on the clouds and your plans.',
            'Prepare yourself for spontaneous hydration.',
            'It might rain. Or it might not. Who knows?',
            'The forecast suggests a damp possibility.',
            'Plan for precipitation, just to be safe.',
            'There\'s a chance of a little bit of wet.',
            'The clouds look suspicious, just a heads up.',
            'The weather is hedging its bets today.',
            'An umbrella might not be a bad idea.',
            'Probability of wetness is non-zero.',
            'The sky is considering a shower later.',
            'Don\'t be too surprised if it sprinkles.',
            'Precipitation is on the potential menu.',
            'A 50/50 chance of liquid sunshine.',
            'The clouds are gathering, just so you know.',
            'Keep your fingers crossed for dry roads.',
            'It\'s a coin toss for your hair today.',
        ],
        'drizzle' => [
            'Just a rather light atmospheric dampening.',
            'The sky is subtly hydrating everything.',
            'You might not need an umbrella, but maybe.',
            'A fine mist of liquid inconvenience.',
            'Like proper rain, but much less committed.',
            'It\'s barely raining. Don\'t overreact.',
            'The world is getting a gentle spritz.',
            'Prepare for a mild case of dampness.',
            'A light, persistent sort of wetness.',
            'Nature\'s humidifier is currently on low.',
            'Just enough wet to annoy your hair.',
            'More of a suggestion of rain, really.',
            'The ground is very slowly becoming damp.',
            'Don\'t expect puddles, just general wet.',
            'The sky is whispering sweet nothings.',
            'A gentle, almost imperceptible shower.',
            'Your car will get a very light rinse.',
            'A subtle reminder that water exists.',
            'Not quite full rain, not quite dry.',
            'The air is feeling a bit dewy today.',
        ],
        'snow_or_ice' => [
            'Winter has decided to make an appearance.',
            'Exercise caution. The ground is slippery.',
            'It\'s like the world turned into a freezer.',
            'Prepare for slippery sidewalks and roads.',
            'Bring traction, patience, and warm hands.',
            'Your commute just got a little more epic.',
            'The world is looking quite frosty today.',
            'Snow or ice. Choose your adventure wisely.',
            'A good day for cautious, tiny steps.',
            'Nature\'s decided to add a layer of white.',
            'Drive carefully, or perhaps not at all.',
            'Embrace the chill and the slippery bits.',
            'Roads are going to be tricky out there.',
            'The ground is now a winter wonderland.',
            'Watch your step. Seriously, watch it.',
            'Your car will look great covered in ice.',
            'Time to dig out the shovel and warm socks.',
            'It\'s a bit nippy and a tad slick outside.',
            'The world has a fresh, slick coat today.',
            'Winter decided to go all in with the cold today.',
        ],
        'fog_or_haze' => [
            'Visibility is currently on vacation.',
            'The world is currently playing hide and seek.',
            'Expect things to be a bit blurry outside.',
            'Don\'t forget your foghorn. Or maybe not.',
            'Drive carefully, or you\'ll miss your turn.',
            'The air is a bit thick with mystery.',
            'It\'s a good day for very short commutes.',
            'The world is looking rather atmospheric.',
            'Prepare for an unexpected lack of clarity.',
            'Your sense of direction will be tested.',
            'The sky decided to wear a filter today.',
            'Everything is just a little bit muted.',
            'Hope you enjoy the soft focus look.',
            'Be extra cautious, things are obscured.',
            'The air is quite opaque this morning.',
            'Not a great day for distant viewing.',
            'The world is veiled in a gentle mist.',
            'It\'s a bit soupy out there, literally.',
            'You\'ll have to squint to see clearly.',
            'Like a soft-focus lens on the world.',
        ],
        'extreme_heat' => [
            'The sun is running the room today.',
            'Hydrate or evaporate. It\'s truly your choice.',
            'Don\'t forget to moisturize with sweat.',
            'It\'s too hot to think, let alone move.',
            'The air is a warm hug you didn\'t ask for.',
            'Prepare for an intense personal summer.',
            'Your car seat is now essentially a griddle.',
            'Seek shade. Hydrate often. Then repeat.',
            'The sun means business. Stay indoors.',
            'The world is currently a convection oven.',
            'Not a good day for outdoor activities.',
            'Hope you really enjoy sweating profusely.',
            'It\'s like walking into a hair dryer.',
            'Embrace the lethargy. It\'s too hot.',
            'The pavement is showing off its heat.',
            'Your comfort level is dropping fast.',
            'Consider existing purely as a puddle.',
            'The sun is feeling aggressive today.',
            'Find the nearest air conditioner. Now.',
            'It\'s a good day to stay very, very still.',
        ],
        'hot_humid_rain' => [
            'It\'s a sticky, steamy, soggy kind of day.',
            'Prepare for a thorough, warm drenching.',
            'The air is currently showering you completely.',
            'Like a tropical rainforest, but less exotic.',
            'Expect to feel both wet and clammy.',
            'Your clothes will probably cling today.',
            'The air is 100% water vapor and warmth.',
            'It\'s a sauna with extra precipitation.',
            'Don\'t bother drying off, it\'s pointless.',
            'Humidity and rain. A delightful combo.',
            'Nature\'s trying to make a swamp out here.',
            'Your hair will achieve maximum frizz.',
            'Welcome to the great outdoors sauna.',
            'The air is heavy with moisture and heat.',
            'Hope you enjoy feeling perpetually damp.',
            'It\'s a warm rain, but still quite wet.',
            'Everything feels sticky and soft today.',
            'The air is practically chewable right now.',
            'Get ready for a thoroughly steamy day.',
            'A hot, wet blanket has descended upon us.',
        ],
        'humid' => [
            'The air is wearing a heavy blanket today.',
            'Prepare to feel perpetually sticky and warm.',
            'It\'s like walking through invisible soup.',
            'Your hair has officially given up all hope.',
            'The atmosphere is thick with moisture.',
            'Don\'t expect to feel truly dry today.',
            'Nature\'s decided to give everything a sheen.',
            'A good day to move very slowly indeed.',
            'The air is doing its best to cling to you.',
            'Hope you like the feeling of damp skin.',
            'Everything feels a bit heavier today.',
            'Welcome to the world of constant stickiness.',
            'Your clothes might feel a bit clingy.',
            'The air conditioner is your best friend.',
            'It\'s a bit like living in a warm cloud.',
            'Perspiration is your new personal accessory.',
            'Breathing deeply will feel like work.',
            'The air definitely has extra weight today.',
            'Expect things to take longer to dry.',
            'The world is feeling a little bit soft.',
        ],
        'feels_hotter' => [
            'The temperature is lying to you today.',
            'It feels warmer than the numbers say.',
            'Prepare for an unexpected level of warmth.',
            'The air has a sneaky way of feeling hotter.',
            'Your internal thermometer is accurate.',
            'Don\'t trust the official temperature.',
            'It\'s subtly warmer than you\'d expect.',
            'The conditions combine to raise the heat.',
            'Expect to feel a little extra toasted.',
            'The air is working overtime to feel warm.',
            'The heat index is the actual forecast.',
            'It\'s a deceptively warm sort of day.',
            'The sun has extra enthusiasm today.',
            'Your comfort level will definitely be tested.',
            'It\'s not just you, it really is warmer.',
            'That\'s the ambient warmth trying to fool you.',
            'The weather is playing tricks on your senses.',
            'Just a friendly heads up, it\'s hotter.',
            'Get ready for a bit of a heat surprise.',
            'The sun\'s rays are particularly potent.',
        ],
        'windy' => [
            'Hold onto your hat. And everything else.',
            'The air is having a very active day.',
            'Prepare for some unexpected hair styling.',
            'It\'s a bit blustery, just so you know.',
            'The wind is making its presence known.',
            'Don\'t expect calm; prepare for gusts.',
            'Nature\'s trying to reorganize your stuff.',
            'Your hair will achieve maximum wildness.',
            'Walking straight might be a challenge.',
            'The trees are doing a vigorous dance.',
            'A good day to secure loose plans.',
            'The air is feeling particularly energetic.',
            'Get ready for some impressive gusts.',
            'The wind is having a moment, embrace it.',
            'Expect things to shift around a bit.',
            'The world is full of invisible forces today.',
            'A good day to stay indoors and observe.',
            'Your outdoor laundry plans are cancelled.',
            'The wind is certainly making noise today.',
            'It\'s a bit loud out there, truly.',
        ],
        'cold' => [
            'Embrace the chill. Or, perhaps, stay inside.',
            'Winter is sending its regards today.',
            'Your fingers and toes will feel it first.',
            'Layers are not optional, they are required.',
            'The air is crisp, bordering on painful.',
            'Prepare for a brisk and unforgiving day.',
            'Your breath will be visible, just so you know.',
            'A good day for hot cocoa and warm blankets.',
            'The world is trying to freeze you gently.',
            'Don\'t forget your hat, gloves, and scarf.',
            'It\'s a bit nippy, to put it mildly.',
            'The air is brisk in an unfriendly way.',
            'Hope you like the feeling of fresh frost.',
            'Your nose will probably be turning red soon.',
            'The sun is out, but it\'s purely decorative.',
            'Get ready for goosebumps and shivers.',
            'The world is a walk-in freezer today.',
            'Consider staying wrapped until spring.',
            'Time to bundle up and stay cozy indoors.',
            'The chill factor is quite high today.',
        ],
        'cloudy' => [
            'The sun is currently playing hide and seek.',
            'Expect a generally gray and muted day.',
            'The sky has decided to be a bit reserved.',
            'A good day for introspection, or naps.',
            'Don\'t expect any dramatic sunbeams today.',
            'The world is wearing a soft, gray filter.',
            'Nature\'s decided to dial down the brightness.',
            'The sky is just a big, fluffy blanket.',
            'Everything is looking a little bit hazy.',
            'Prepare for a day of diffuse lighting.',
            'The clouds are firmly in charge today.',
            'Like a permanent overcast Instagram filter.',
            'The sun is probably still up there somewhere.',
            'It\'s a bit muted, but not entirely unpleasant.',
            'The sky is providing ample natural shade.',
            'Get ready for a day of soft, indirect light.',
            'The world is feeling a little bit shy today.',
            'A good day for tasks that don\'t need sun.',
            'The clouds are putting on a quiet show.',
            'Embrace the gentle, consistent grayness.',
        ],
        'clear' => [
            'The sky is showing off its vastness today.',
            'Enjoy the unadulterated blue overhead.',
            'Prepare for excellent visibility everywhere.',
            'The air is feeling crisp and unobstructed.',
            'A perfect day for seeing things clearly.',
            'No clouds, no haze, just pure sky.',
            'The sun is out with zero distractions.',
            'Nature decided to clean up the atmosphere.',
            'A good day for looking up and feeling small.',
            'The world is putting on a brilliant display.',
            'Expect dazzling sunshine and open views.',
            'The sky is an immaculate canvas today.',
            'Get ready for some fantastic horizons.',
            'The air is wonderfully transparent.',
            'Not a cloud in sight, just pure blue.',
            'Today\'s forecast: absolute clarity and sun.',
            'The world is open and inviting right now.',
            'Sun worshippers, your day has arrived.',
            'Enjoy the unobstructed views around you.',
            'The sky is feeling particularly confident.',
        ],
        'pleasant' => [
            'Today\'s forecast: generally agreeable.',
            'The weather is being surprisingly nice.',
            'Prepare for a thoroughly pleasant day.',
            'Nature is in a particularly good mood.',
            'A perfectly delightful day awaits you.',
            'Don\'t expect any weather complaints today.',
            'The world is feeling quite hospitable.',
            'Enjoy this moment of meteorological peace.',
            'A good day for being outside and happy.',
            'The weather decided to cooperate fully.',
            'Expect comfort and general well-being.',
            'The conditions are remarkably agreeable.',
            'Just a lovely, gentle day all around.',
            'The sky is clearly smiling upon us today.',
            'Get ready for some genuinely nice weather.',
            'The world is ready for your outdoor plans.',
            'This weather feels like a gentle hug.',
            'A day for open windows and happy thoughts.',
            'Everything feels just right out there.',
            'The forecast is simply, beautifully good.',
        ],
    ];

    $scenarioHeckles = $heckles[$scenario] ?? $heckles['pleasant'];
    $conditionKey = implode('|', [
        $scenario,
        $weatherCode,
        (int) floor($temp),
        (int) floor($humidity / 5) * 5,
        (int) floor($wind / 5) * 5,
        (int) floor($rainChance / 10) * 10,
    ]);
    $lineIndex = abs(crc32($conditionKey)) % count($scenarioHeckles);
    $line = $scenarioHeckles[$lineIndex];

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
