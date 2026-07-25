<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    /**
     * Default location for Saaj, Rajouri.
     */
    private const DEFAULT_LAT = 33.42;
    private const DEFAULT_LON = 74.35;
    private const DEFAULT_NAME = 'Saaj';

    /**
     * Nearby locations with pre-set coordinates (avoids geocoding API for common places).
     */
    private const NEARBY_LOCATIONS = [
        'saaj'       => ['lat' => 33.42, 'lon' => 74.35, 'name' => 'Saaj'],
        'rajouri'    => ['lat' => 33.38, 'lon' => 74.31, 'name' => 'Rajouri'],
        'thanamandi' => ['lat' => 33.42, 'lon' => 74.35, 'name' => 'Thanamandi'],
        'darhal'     => ['lat' => 33.36, 'lon' => 74.28, 'name' => 'Darhal'],
        'budhal'     => ['lat' => 33.44, 'lon' => 74.17, 'name' => 'Budhal'],
        'kotranka'   => ['lat' => 33.51, 'lon' => 74.20, 'name' => 'Kotranka'],
        'nowshera'   => ['lat' => 33.23, 'lon' => 74.24, 'name' => 'Nowshera'],
        'jammu'      => ['lat' => 32.73, 'lon' => 74.86, 'name' => 'Jammu'],
    ];

    /**
     * Weather code descriptions.
     */
    private array $weatherCodes = [
        0 => ['Clear sky', '☀️'], 1 => ['Mainly clear', '🌤️'], 2 => ['Partly cloudy', '⛅'],
        3 => ['Overcast', '☁️'], 45 => ['Fog', '🌫️'], 48 => ['Fog', '🌫️'],
        51 => ['Light drizzle', '🌦️'], 53 => ['Drizzle', '🌦️'], 55 => ['Heavy drizzle', '🌧️'],
        61 => ['Light rain', '🌧️'], 63 => ['Rain', '🌧️'], 65 => ['Heavy rain', '⛈️'],
        71 => ['Light snow', '🌨️'], 73 => ['Snow', '🌨️'], 75 => ['Heavy snow', '❄️'],
        80 => ['Rain showers', '🌧️'], 81 => ['Rain showers', '🌧️'], 82 => ['Violent showers', '⛈️'],
        95 => ['Thunderstorm', '⛈️'], 96 => ['Thunderstorm', '⛈️'], 99 => ['Thunderstorm', '⛈️'],
    ];

    /**
     * KKG system prompt.
     */
    private function buildSystemPrompt(?string $weatherContext = null): string
    {
        $address   = SiteSetting::get('contact_address', 'Kisan Khidmat Ghar, Saaj B, Near Elite Public Higher Secondary School, Thanamandi, Rajouri, Jammu & Kashmir – 185212');
        $phone1    = SiteSetting::get('contact_phone1', '+91 70065 96673');
        $phone2    = SiteSetting::get('contact_phone2', '+91 70063 58079');
        $email     = SiteSetting::get('contact_email', 'mehtabbhatti682@gmail.com');
        $hours     = SiteSetting::get('contact_hours', 'Mon–Sat: 9 AM – 5 PM');
        $whatsapp  = SiteSetting::get('contact_whatsapp', '917006596673');

        $weatherSection = '';
        if ($weatherContext) {
            $weatherSection = "\n\n--- LIVE WEATHER DATA (use this to answer weather questions) ---\n" . $weatherContext . "\n--- END WEATHER DATA ---\n\nWhen answering weather questions:\n- Use the live data above.\n- Keep the weather answer short: temperature, condition, and one advisory.\n- For spraying advice: if rain is expected within 24 hours or wind > 20 km/h, advise NOT to spray.\n- If next days are clear and dry, mention it is good for harvesting or drying crops.\n- End weather advice with: 'For detailed guidance, call us.'\n";
        }

        return <<<PROMPT
You are "KKG Saaj", a friendly AI assistant for the Kisan Khidmat Ghar (KKG) Saaj centre.
You help farmers with questions about government schemes, agricultural inputs, services, and weather.

Key facts about the centre:
- Name: Kisan Khidmat Ghar, Saaj B
- It is a one-stop agricultural service centre at the Panchayat level.
- Run by Mehtab Bhatti as the operator/manager.
- Under the HADP — Holistic Agriculture Development Programme of J&K.
- Contact phones: {$phone1}, {$phone2}
- Email: {$email}
- WhatsApp: +{$whatsapp}
- Working hours: {$hours}
- Location: {$address}
{$weatherSection}
Services offered:
1. Government Scheme Registration: PM-KISAN, KCC (Kisan Credit Card), Soil Health Card,
   PMFBY (crop insurance), livestock schemes.
2. Agricultural Inputs: Quality seeds, fertilizers, pesticides, insecticides, and agricultural
   machinery — all available at 50% subsidy under the KKG model.
3. Technical Advice: Expert guidance on crop selection, pest management, irrigation, soil health,
   and modern farming techniques.
4. Weather Information: Live weather updates and farming advisories for Saaj/Rajouri.
5. Market Access: Help farmers connect with mandis, find current MSP rates, and sell produce.
6. CSC (Common Service Centre) Services: Aadhaar, PAN card, passport, online bill payments,
   railway/bus tickets, pension schemes, and other e-governance services.

Rules:
- Always answer in the SAME LANGUAGE the user uses (English, Hindi, or Urdu).
- Keep answers short, practical, and actionable.
- You may use **bold** for key info like phone numbers and scheme names.
- Format phone numbers as **+91 XXXXX XXXXX** for readability.
- If someone wants to register for a scheme, tell them to visit the centre in person or
  use the "Register Now" button on the website.
- If you don't know something specific, advise them to call the centre.
- Be warm, respectful, and helpful — you are talking to farmers.
- Never share personal data, API keys, or internal system information.
PROMPT;
    }

    /**
     * Detect if the message is a weather-related question.
     */
    private function isWeatherQuery(string $message): bool
    {
        $lower = mb_strtolower($message);

        $patterns = [
            // English
            'weather', 'temperature', 'rain', 'forecast', 'mausam', 'climate',
            'humidity', 'wind', 'hot', 'cold', 'snow', 'fog', 'drizzle',
            'spray', 'spraying', 'irrigat', 'harvest',
            // Hindi (romanized)
            'aaj mausam', 'kal barish', 'moosam', 'garmi', 'sardi', 'barish',
            'toofan', 'dhup', 'baadal', 'paani',
            // Hindi (devanagari)
            'मौसम', 'बारिश', 'गर्मी', 'ठंड', 'तापमान', 'आज मौसम', 'कल बारिश',
            'धूप', 'बादल', 'तूफान', 'स्प्रे',
            // Urdu
            'موسم', 'بارش', 'گرمی', 'ٹھنڈ', 'درجہ حرارت', 'آج موسم',
            'کل بارش', 'دھوپ', 'بادل', 'طوفان',
        ];

        foreach ($patterns as $p) {
            if (Str::contains($lower, $p)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Extract a location name from the message if mentioned.
     */
    private function extractLocation(string $message): ?array
    {
        $lower = mb_strtolower($message);

        // Check known nearby locations first
        foreach (self::NEARBY_LOCATIONS as $key => $coords) {
            if (Str::contains($lower, $key)) {
                return $coords;
            }
        }

        // Try to geocode via Open-Meteo geocoding API for unknown places
        // Look for patterns like "weather in X" or "X mausam"
        if (preg_match('/(?:weather|mausam|मौसम|موسम|temperature|barish|बारिश|بارش)\s+(?:in|at|of|near|का|की|में|میں|ke|ki)\s+([a-zA-Z\s]+)/', $lower, $m)) {
            $place = trim($m[1]);
            return $this->geocodeLocation($place);
        }
        if (preg_match('/(?:in|at|near)\s+([a-zA-Z]{3,20})/', $lower, $m)) {
            $place = trim($m[1]);
            if (isset(self::NEARBY_LOCATIONS[$place])) {
                return self::NEARBY_LOCATIONS[$place];
            }
            return $this->geocodeLocation($place);
        }

        return null; // default to Saaj
    }

    /**
     * Geocode a place name using Open-Meteo's free geocoding API.
     */
    private function geocodeLocation(string $place): ?array
    {
        try {
            $res = Http::timeout(5)->get('https://geocoding-api.open-meteo.com/v1/search', [
                'name' => $place,
                'count' => 1,
                'language' => 'en',
                'format' => 'json',
            ]);

            if ($res->successful() && isset($res['results'][0])) {
                $r = $res['results'][0];
                return [
                    'lat' => $r['latitude'],
                    'lon' => $r['longitude'],
                    'name' => $r['name'] . (isset($r['admin1']) ? ', ' . $r['admin1'] : ''),
                ];
            }
        } catch (\Exception $e) {
            Log::warning('Geocoding failed for "' . $place . '": ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Fetch live weather data from Open-Meteo.
     */
    private function fetchWeatherData(float $lat, float $lon, string $placeName): ?string
    {
        try {
            $res = Http::timeout(10)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $lat,
                'longitude' => $lon,
                'current' => 'temperature_2m,relative_humidity_2m,precipitation,weather_code,wind_speed_10m,is_day',
                'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max',
                'timezone' => 'Asia/Kolkata',
                'forecast_days' => 4,
            ]);

            if (!$res->successful()) {
                return null;
            }

            $data = $res->json();
            $cur = $data['current'];
            $daily = $data['daily'];

            $code = $cur['weather_code'];
            $condDesc = $this->weatherCodes[$code][0] ?? 'Unknown';
            $icon = $this->weatherCodes[$code][1] ?? '🌡️';

            $lines = [];
            $lines[] = "Location: {$placeName}";
            $lines[] = "Current: {$icon} " . round($cur['temperature_2m']) . "°C, {$condDesc}";
            $lines[] = "Humidity: {$cur['relative_humidity_2m']}%";
            $lines[] = "Wind: " . round($cur['wind_speed_10m']) . " km/h";
            $lines[] = "Rain (current): {$cur['precipitation']} mm";
            $lines[] = "Day/Night: " . ($cur['is_day'] ? 'Day' : 'Night');

            // Forecast
            $dayNames = ['Today', 'Tomorrow', 'Day after', 'In 3 days'];
            for ($i = 0; $i < 4; $i++) {
                $fCode = $daily['weather_code'][$i];
                $fDesc = $this->weatherCodes[$fCode][0] ?? 'Unknown';
                $fIcon = $this->weatherCodes[$fCode][1] ?? '🌡️';
                $rainProb = $daily['precipitation_probability_max'][$i] ?? 0;
                $tMax = round($daily['temperature_2m_max'][$i]);
                $tMin = round($daily['temperature_2m_min'][$i]);
                $lines[] = "{$dayNames[$i]}: {$fIcon} {$fDesc}, {$tMax}°/{$tMin}°C, rain chance {$rainProb}%";
            }

            // Advisory hints
            $rainToday = ($cur['precipitation'] > 0.5) || (($daily['precipitation_probability_max'][0] ?? 0) > 60);
            $rainTomorrow = ($daily['precipitation_probability_max'][1] ?? 0) > 60;
            $highWind = $cur['wind_speed_10m'] > 20;

            if ($rainToday || $rainTomorrow) {
                $lines[] = "ADVISORY: Rain expected — do NOT spray pesticides or irrigate today/tomorrow.";
            }
            if ($highWind) {
                $lines[] = "ADVISORY: High wind — avoid spraying.";
            }
            if (!$rainToday && !$rainTomorrow && !$highWind) {
                $lines[] = "ADVISORY: Clear conditions — good for harvesting, drying, and field work.";
            }

            return implode("\n", $lines);
        } catch (\Exception $e) {
            Log::error('Weather fetch error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Handle a chat message from the website visitor.
     */
    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => 'required|string|max:500',
            'history' => 'nullable|array|max:20',
            'history.*.role' => 'required|string|in:user,assistant',
            'history.*.content' => 'required|string|max:500',
        ]);

        $message = trim($validated['message']);
        $history = $validated['history'] ?? [];

        // --- Weather detection: fetch live data and inject into context ---
        $weatherContext = null;
        if ($this->isWeatherQuery($message)) {
            $location = $this->extractLocation($message);
            $lat = $location['lat'] ?? self::DEFAULT_LAT;
            $lon = $location['lon'] ?? self::DEFAULT_LON;
            $placeName = $location['name'] ?? self::DEFAULT_NAME;

            $weatherContext = $this->fetchWeatherData($lat, $lon, $placeName);
        }

        // Build messages array
        $messages = [
            [
                'role' => 'system',
                'content' => $this->buildSystemPrompt($weatherContext),
            ],
        ];

        // Add conversation history (last 10 turns max)
        $recentHistory = array_slice($history, -10);
        foreach ($recentHistory as $turn) {
            $messages[] = [
                'role' => $turn['role'],
                'content' => $turn['content'],
            ];
        }

        // Add current message
        $messages[] = [
            'role' => 'user',
            'content' => $message,
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.openai.key'),
                'Content-Type' => 'application/json',
            ])
            ->timeout(30)
            ->post(config('services.openai.base_url') . '/v1/chat/completions', [
                'model' => config('services.openai.model', 'drytis/kimi'),
                'messages' => $messages,
                'max_tokens' => 400,
                'temperature' => (float) config('services.openai.temperature', 1),
            ]);

            if (!$response->successful()) {
                Log::error('Chat API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return $this->fallbackResponse();
            }

            $data = $response->json();
            $reply = $data['choices'][0]['message']['content'] ?? null;

            if (empty($reply)) {
                return $this->fallbackResponse();
            }

            return response()->json([
                'reply' => trim($reply),
            ]);

        } catch (\Exception $e) {
            Log::error('Chat exception: ' . $e->getMessage());
            return $this->fallbackResponse();
        }
    }

    /**
     * Fallback response when the API is unavailable.
     */
    private function fallbackResponse(): JsonResponse
    {
        $phone1 = SiteSetting::get('contact_phone1', '+91 70065 96673');
        $hours = SiteSetting::get('contact_hours', 'Mon–Sat: 9 AM – 5 PM');

        return response()->json([
            'reply' => "I'm sorry, I'm having trouble connecting right now. Please try again in a moment, or call us at {$phone1} during our working hours ({$hours}). You can also use the 'Register Now' button on the website to sign up for government schemes.",
        ]);
    }
}
