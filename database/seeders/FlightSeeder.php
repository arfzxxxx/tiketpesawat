<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Flight;
use Carbon\Carbon;

class FlightSeeder extends Seeder
{
    public function run(): void
    {
        $flights = [];

        // Daftar maskapai domestik dan internasional
        $airlines = [
            'Garuda Indonesia', 'Citilink', 'Lion Air', 'Batik Air', 'Super Air Jet',
            'AirAsia', 'Pelita Air', 'Wings Air', 'Sriwijaya Air', 'NAM Air',
            'Singapore Airlines', 'Malaysia Airlines', 'Qatar Airways', 'Emirates',
            'ANA Japan', 'Thai Airways', 'Cathay Pacific', 'Turkish Airlines', 'Korean Air'
        ];

        // Kota dan bandara domestik
        $domesticCities = [
            'Jakarta (CGK)', 'Bali (DPS)', 'Surabaya (SUB)', 'Medan (KNO)', 'Makassar (UPG)',
            'Lombok (LOP)', 'Yogyakarta (YIA)', 'Pontianak (PNK)', 'Balikpapan (BPN)', 'Palembang (PLM)'
        ];

        // Kota dan negara internasional
        $internationalCities = [
            'Singapore (SIN)', 'Kuala Lumpur (KUL)', 'Bangkok (BKK)', 'Tokyo (NRT)',
            'Hong Kong (HKG)', 'Seoul (ICN)', 'Doha (DOH)', 'Dubai (DXB)', 'Sydney (SYD)', 'Amsterdam (AMS)'
        ];

        // Gabungkan semua destinasi
        $allCities = array_merge($domesticCities, $internationalCities);

        // Buat 150 data penerbangan acak
        for ($i = 0; $i < 150; $i++) {
            $origin = $allCities[array_rand($allCities)];
            $destination = $allCities[array_rand($allCities)];
            while ($destination === $origin) {
                $destination = $allCities[array_rand($allCities)];
            }

            $airline = $airlines[array_rand($airlines)];

            // Tanggal mulai dari 17 bulan ini sampai 17 bulan depan
            $startDate = Carbon::createFromDate(now()->year, now()->month, 17);
            $endDate = (clone $startDate)->addMonth();
            $departure_time = $startDate->copy()->addDays(rand(0, $endDate->diffInDays($startDate)))
                ->setTime(rand(5, 22), rand(0, 59));

            // Durasi penerbangan: domestik (1-3 jam), internasional (4-12 jam)
            $isInternational = $this->isInternational($origin, $destination);
            $flightDuration = $isInternational ? rand(4, 12) : rand(1, 3);

            $arrival_time = (clone $departure_time)->addHours($flightDuration)->addMinutes(rand(0, 59));

            // Harga disesuaikan
            $price = $isInternational ? rand(1500000, 15000000) : rand(400000, 2500000);

            $flights[] = [
                'airline' => $airline,
                'origin' => $origin,
                'destination' => $destination,
                'departure_time' => $departure_time,
                'arrival_time' => $arrival_time,
                'price' => $price,
            ];
        }

        // Masukkan ke database
        foreach ($flights as $data) {
            Flight::create($data);
        }
    }

    /**
     * Deteksi apakah penerbangan internasional (asal dan tujuan beda negara)
     */
    private function isInternational($origin, $destination): bool
    {
        $domesticKeywords = ['Jakarta', 'Bali', 'Surabaya', 'Medan', 'Makassar', 'Lombok', 'Yogyakarta', 'Pontianak', 'Balikpapan', 'Palembang'];
        $isOriginDomestic = $this->containsAny($origin, $domesticKeywords);
        $isDestinationDomestic = $this->containsAny($destination, $domesticKeywords);
        return !($isOriginDomestic && $isDestinationDomestic);
    }

    private function containsAny($string, $array): bool
    {
        foreach ($array as $item) {
            if (stripos($string, $item) !== false) {
                return true;
            }
        }
        return false;
    }
}
