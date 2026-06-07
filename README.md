# Weather Heckler

A high-contrast LaraPaper/TRMNL weather recipe for e-ink displays. It leads with a short sarcastic forecast line, then keeps the actual weather evidence in a large bottom stat band.

![Weather Heckler preview](preview.png)

The layout was tuned for a Kindle Paperwhite 7th Gen in landscape mode, but it uses LaraPaper device CSS variables so it can adapt to other display sizes.

## Heckles

The recipe ships with 300 static heckles generated once with Gemini: 20 lines each for 15 weather scenarios. It does not call Gemini at runtime.

The scenario is selected from the current WMO weather code, apparent temperature, rain odds, humidity, wind, and actual temperature. The specific line is chosen deterministically from the broad scenario, so refreshes keep the same heckle while the condition stays rainy, humid, windy, clear, and so on.

## Files

- `weather-heckler.blade.php` - the LaraPaper render markup.

## Data Source

Use Open-Meteo with current apparent temperature, humidity, wind, and daily high/low/rain probability:

```text
https://api.open-meteo.com/v1/forecast?latitude=YOUR_LATITUDE&longitude=YOUR_LONGITUDE&current=temperature_2m,relative_humidity_2m,apparent_temperature,precipitation,weather_code,wind_speed_10m&daily=temperature_2m_max,temperature_2m_min,precipitation_probability_max&timezone=YOUR_TIMEZONE&forecast_days=1
```

No API key is needed for Open-Meteo.

## Setup

1. Create or edit a LaraPaper recipe plugin.
2. Set the polling URL to the Open-Meteo URL above.
3. Paste `weather-heckler.blade.php` into the recipe markup field.
4. Edit `$place` and `$timezone` at the top of the markup.
5. Render once and check the generated image on your device model.

## Notes

- Set `$place` and `$timezone` before rendering.
- The recipe intentionally uses only black, white, and grayscale text for clean e-ink rendering.
- The bottom band uses `var(--screen-h, 670px)` so LaraPaper's device model controls the real canvas height.
