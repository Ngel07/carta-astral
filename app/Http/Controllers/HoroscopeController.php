<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class HoroscopeController extends Controller
{
    /**
     * Mostrar el formulario principal
     */
    public function index()
    {
        return view('horoscope.form');
    }

    /**
     * Procesar el formulario y obtener el horóscopo
     */
    public function getHoroscope(Request $request)
    {
        $validated = $request->validate([
            'birthdate' => [
                'required',
                'date',
                'before:today',
                'after:1900-01-01'
            ],
        ], [
            'birthdate.required' => 'La fecha de nacimiento es obligatoria.',
            'birthdate.date' => 'Ingresa una fecha válida.',
            'birthdate.before' => 'La fecha debe ser anterior a hoy.',
            'birthdate.after' => 'La fecha debe ser posterior a 1900.',
        ]);

        $birthdate = $validated['birthdate'];
        $sign = $this->calculateZodiacSign($birthdate);

        Log::info("📋 Consultando horóscopo para: {$sign}");

        $horoscope = $this->fetchHoroscopeFromAPI($sign);

        if ($horoscope === null) {
            Log::error("❌ No se pudo obtener horóscopo para {$sign}");
            return back()
                ->withInput()
                ->with('error', 'No se pudo obtener el horóscopo. La API puede estar temporalmente no disponible. Por favor, intenta de nuevo.');
        }

        Log::info("✅ Horóscopo obtenido exitosamente");

        return view('horoscope.result', [
            'sign' => $this->getSpanishSignName($sign),
            'signEnglish' => $sign,
            'horoscope' => $horoscope,
            'birthdate' => $birthdate,
            'emoji' => $this->getSignEmoji($sign)
        ]);
    }

    /**
     * Obtener horóscopo desde la API pública
     * API: Horoscope App API (Vercel)
     * Endpoint: https://horoscope-app-api.vercel.app
     */
    private function fetchHoroscopeFromAPI(string $sign): ?array
    {
        $url = "https://horoscope-app-api.vercel.app/api/v1/get-horoscope/daily";

        Log::info("🌐 Llamando a Horoscope API", [
            'url' => $url,
            'sign' => $sign,
            'day' => 'TODAY'
        ]);

        try {
            // La API requiere el signo en UPPERCASE
            $response = Http::timeout(15)
                ->get($url, [
                    'sign' => strtoupper($sign),
                    'day' => 'TODAY'
                ]);

            Log::info("📡 Respuesta recibida", [
                'status' => $response->status(),
            ]);

            if ($response->successful()) {
                $rawData = $response->json();

                Log::info("✅ Datos parseados", ['data' => $rawData]);

                // Verificar estructura de la respuesta
                if (isset($rawData['success']) && $rawData['success'] === true && isset($rawData['data']['horoscope_data'])) {

                    // Adaptar al formato que espera nuestra vista
                    $horoscope = [
                        'date_range' => $this->getDateRange($sign),
                        'current_date' => $rawData['data']['date'] ?? now()->format('M j, Y'),
                        'description' => $rawData['data']['horoscope_data'],
                        'compatibility' => $this->getCompatibility($sign),
                        'mood' => $this->getRandomMood(),
                        'color' => $this->getSignColor($sign),
                        'lucky_number' => (string)$this->getLuckyNumber($sign),
                        'lucky_time' => $this->getLuckyTime()
                    ];

                    return $horoscope;
                }

                Log::warning("⚠️ Respuesta de API con estructura inesperada", ['data' => $rawData]);
                return null;
            }

            Log::error("❌ API respondió con error HTTP: {$response->status()}", [
                'body' => $response->body()
            ]);

            return null;

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error("❌ Error de conexión con la API", [
                'message' => $e->getMessage(),
            ]);
            return null;

        } catch (\Exception $e) {
            Log::error("❌ Error inesperado", [
                'type' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return null;
        }
    }

    /**
     * Calcular el signo zodiacal basado en la fecha de nacimiento
     */
    private function calculateZodiacSign(string $birthdate): string
    {
        $date = Carbon::parse($birthdate);
        $day = $date->day;
        $month = $date->month;

        $zodiacSigns = [
            ['name' => 'capricorn', 'start' => [12, 22], 'end' => [1, 19]],
            ['name' => 'aquarius', 'start' => [1, 20], 'end' => [2, 18]],
            ['name' => 'pisces', 'start' => [2, 19], 'end' => [3, 20]],
            ['name' => 'aries', 'start' => [3, 21], 'end' => [4, 19]],
            ['name' => 'taurus', 'start' => [4, 20], 'end' => [5, 20]],
            ['name' => 'gemini', 'start' => [5, 21], 'end' => [6, 20]],
            ['name' => 'cancer', 'start' => [6, 21], 'end' => [7, 22]],
            ['name' => 'leo', 'start' => [7, 23], 'end' => [8, 22]],
            ['name' => 'virgo', 'start' => [8, 23], 'end' => [9, 22]],
            ['name' => 'libra', 'start' => [9, 23], 'end' => [10, 22]],
            ['name' => 'scorpio', 'start' => [10, 23], 'end' => [11, 21]],
            ['name' => 'sagittarius', 'start' => [11, 22], 'end' => [12, 21]],
        ];

        foreach ($zodiacSigns as $zodiac) {
            [$startMonth, $startDay] = $zodiac['start'];
            [$endMonth, $endDay] = $zodiac['end'];

            if ($startMonth > $endMonth) {
                if ($month == $startMonth && $day >= $startDay) {
                    return $zodiac['name'];
                }
                if ($month == $endMonth && $day <= $endDay) {
                    return $zodiac['name'];
                }
            } else {
                if (($month == $startMonth && $day >= $startDay) ||
                    ($month == $endMonth && $day <= $endDay) ||
                    ($month > $startMonth && $month < $endMonth)) {
                    return $zodiac['name'];
                }
            }
        }

        return 'capricorn';
    }

    /**
     * Obtener rango de fechas del signo
     */
    private function getDateRange(string $sign): string
    {
        $ranges = [
            'aries' => 'Mar 21 - Abr 19',
            'taurus' => 'Abr 20 - May 20',
            'gemini' => 'May 21 - Jun 20',
            'cancer' => 'Jun 21 - Jul 22',
            'leo' => 'Jul 23 - Ago 22',
            'virgo' => 'Ago 23 - Sep 22',
            'libra' => 'Sep 23 - Oct 22',
            'scorpio' => 'Oct 23 - Nov 21',
            'sagittarius' => 'Nov 22 - Dic 21',
            'capricorn' => 'Dic 22 - Ene 19',
            'aquarius' => 'Ene 20 - Feb 18',
            'pisces' => 'Feb 19 - Mar 20'
        ];

        return $ranges[$sign] ?? '';
    }

    /**
     * Obtener compatibilidad del signo
     */
    private function getCompatibility(string $sign): string
    {
        $compatibility = [
            'aries' => 'Leo, Sagitario',
            'taurus' => 'Virgo, Capricornio',
            'gemini' => 'Libra, Acuario',
            'cancer' => 'Escorpio, Piscis',
            'leo' => 'Aries, Sagitario',
            'virgo' => 'Tauro, Capricornio',
            'libra' => 'Géminis, Acuario',
            'scorpio' => 'Cáncer, Piscis',
            'sagittarius' => 'Aries, Leo',
            'capricorn' => 'Tauro, Virgo',
            'aquarius' => 'Géminis, Libra',
            'pisces' => 'Cáncer, Escorpio'
        ];

        return $compatibility[$sign] ?? 'Leo';
    }

    /**
     * Obtener color del signo
     */
    private function getSignColor(string $sign): string
    {
        $colors = [
            'aries' => 'Rojo',
            'taurus' => 'Verde',
            'gemini' => 'Amarillo',
            'cancer' => 'Blanco',
            'leo' => 'Dorado',
            'virgo' => 'Azul marino',
            'libra' => 'Rosa',
            'scorpio' => 'Rojo oscuro',
            'sagittarius' => 'Púrpura',
            'capricorn' => 'Negro',
            'aquarius' => 'Azul',
            'pisces' => 'Verde mar'
        ];

        return $colors[$sign] ?? 'Azul';
    }

    /**
     * Obtener número de la suerte basado en el signo
     */
    private function getLuckyNumber(string $sign): int
    {
        $numbers = [
            'aries' => 9,
            'taurus' => 6,
            'gemini' => 5,
            'cancer' => 2,
            'leo' => 1,
            'virgo' => 5,
            'libra' => 6,
            'scorpio' => 8,
            'sagittarius' => 3,
            'capricorn' => 8,
            'aquarius' => 4,
            'pisces' => 7
        ];

        return $numbers[$sign] ?? rand(1, 9);
    }

    /**
     * Obtener hora de la suerte aleatoria
     */
    private function getLuckyTime(): string
    {
        $times = ['7am', '9am', '12pm', '3pm', '6pm', '9pm'];
        return $times[array_rand($times)];
    }

    /**
     * Obtener mood aleatorio
     */
    private function getRandomMood(): string
    {
        $moods = ['😊', '🌟', '✨', '💫', '🔥', '💪', '🎯', '⭐'];
        return $moods[array_rand($moods)];
    }

    /**
     * Obtener el nombre del signo en español
     */
    private function getSpanishSignName(string $sign): string
    {
        $translations = [
            'aries' => 'Aries',
            'taurus' => 'Tauro',
            'gemini' => 'Géminis',
            'cancer' => 'Cáncer',
            'leo' => 'Leo',
            'virgo' => 'Virgo',
            'libra' => 'Libra',
            'scorpio' => 'Escorpio',
            'sagittarius' => 'Sagitario',
            'capricorn' => 'Capricornio',
            'aquarius' => 'Acuario',
            'pisces' => 'Piscis',
        ];

        return $translations[$sign] ?? ucfirst($sign);
    }

    /**
     * Obtener el emoji del signo zodiacal
     */
    private function getSignEmoji(string $sign): string
    {
        $emojis = [
            'aries' => '♈',
            'taurus' => '♉',
            'gemini' => '♊',
            'cancer' => '♋',
            'leo' => '♌',
            'virgo' => '♍',
            'libra' => '♎',
            'scorpio' => '♏',
            'sagittarius' => '♐',
            'capricorn' => '♑',
            'aquarius' => '♒',
            'pisces' => '♓',
        ];

        return $emojis[$sign] ?? '⭐';
    }
}
