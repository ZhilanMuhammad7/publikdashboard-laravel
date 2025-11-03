<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class MotivationService
{
    protected $apiEndpoints = [
        'https://api.quotable.io/random?tags=motivational',
        'https://zenquotes.io/api/random',
        'https://type.fit/api/quotes'
    ];

    public function getRandomMotivation()
    {
        // Daftar quote lokal sebagai fallback
        $localQuotes = [
            [
                'quote' => 'Kesuksesan tim dimulai dari kontribusi setiap individu.',
                'author' => 'PLN ULP Dumai'
            ],
            [
                'quote' => 'Pelayanan terbaik adalah investasi masa depan.',
                'author' => 'PLN ULP Dumai'
            ],
            [
                'quote' => 'Kerja keras hari ini adalah mimpi yang menjadi kenyataan esok.',
                'author' => 'PLN ULP Dumai'
            ],
            [
                'quote' => 'Ketika bekerja dengan hati, hasilnya akan menyentuh hati pelanggan.',
                'author' => 'PLN ULP Dumai'
            ],
            [
                'quote' => 'Perubahan kecil hari ini menciptakan perbedaan besar besok.',
                'author' => 'PLN ULP Dumai'
            ],
            [
                'quote' => 'Energi positif menciptakan hasil positif.',
                'author' => 'PLN ULP Dumai'
            ],
            [
                'quote' => 'Kebersamaan adalah kunci keberhasilan setiap tim.',
                'author' => 'PLN ULP Dumai'
            ],
            [
                'quote' => 'Setiap tantangan adalah kesempatan untuk tumbuh.',
                'author' => 'PLN ULP Dumai'
            ]
        ];

        // Untuk testing, gunakan quote lokal secara acak
        return $localQuotes[array_rand($localQuotes)];
    }

    protected function fetchFromQuotable()
    {
        try {
            $response = Http::timeout(5)->get($this->apiEndpoints[0]);
            
            if ($response->successful()) {
                $data = $response->json();
                return [
                    'quote' => $data['content'] ?? 'Semangat bekerja untuk melayani pelanggan!',
                    'author' => $data['author'] ?? 'PLN ULP Dumai'
                ];
            }
        } catch (\Exception $e) {
            // Fallback to local quotes if API fails
        }

        return $this->getLocalMotivation();
    }

    protected function getLocalMotivation()
    {
        $localQuotes = [
            'Semangat bekerja untuk melayani pelanggan dengan sepenuh hati!',
            'Kesuksesan dimulai dari tekad untuk memberikan pelayanan terbaik.',
            'Setiap tantangan adalah kesempatan untuk tumbuh dan berkembang.',
            'Bekerja dengan integritas adalah kunci kepercayaan pelanggan.',
            'Energi positif kita akan menerangi masa depan yang lebih baik.',
            'Komitmen terhadap kualitas adalah investasi untuk masa depan.',
            'Bersama kita membangun Indonesia yang lebih terang.',
            'Kesuksesan tim dimulai dari kontribusi setiap individu.',
            'Pelayanan yang tulus menciptakan hubungan yang langgeng.',
            'Innovasi adalah jalan menuju kemajuan yang berkelanjutan.'
        ];

        $randomQuote = $localQuotes[array_rand($localQuotes)];
        
        return [
            'quote' => $randomQuote,
            'author' => 'PLN ULP Dumai'
        ];
    }
}