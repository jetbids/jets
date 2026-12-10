<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AirportSeeder extends Seeder
{
    public function run(): void
    {
        $airports = [
            // United States
            ['icao' => 'KTEB', 'name' => 'Teterboro Airport', 'city' => 'Teterboro', 'country' => 'US', 'is_major_hub' => true],
            ['icao' => 'KPBI', 'name' => 'Palm Beach International Airport', 'city' => 'West Palm Beach', 'country' => 'US', 'is_major_hub' => true],
            ['icao' => 'KLAX', 'name' => 'Los Angeles International Airport', 'city' => 'Los Angeles', 'country' => 'US', 'is_major_hub' => true],
            ['icao' => 'KJFK', 'name' => 'John F. Kennedy International Airport', 'city' => 'New York', 'country' => 'US', 'is_major_hub' => true],
            ['icao' => 'KMIA', 'name' => 'Miami International Airport', 'city' => 'Miami', 'country' => 'US', 'is_major_hub' => true],
            ['icao' => 'KLVX', 'name' => 'Las Vegas Executive Airport', 'city' => 'Las Vegas', 'country' => 'US', 'is_major_hub' => true],
            ['icao' => 'KAPA', 'name' => 'Centennial Airport', 'city' => 'Denver', 'country' => 'US', 'is_major_hub' => true],
            ['icao' => 'KVNY', 'name' => 'Van Nuys Airport', 'city' => 'Van Nuys', 'country' => 'US', 'is_major_hub' => true],
            ['icao' => 'KFTW', 'name' => 'Fort Worth Meacham International Airport', 'city' => 'Fort Worth', 'country' => 'US', 'is_major_hub' => true],
            ['icao' => 'KBFI', 'name' => 'Boeing Field', 'city' => 'Seattle', 'country' => 'US', 'is_major_hub' => true],
            ['icao' => 'KPAO', 'name' => 'Palo Alto Airport', 'city' => 'Palo Alto', 'country' => 'US', 'is_major_hub' => true],
            ['icao' => 'KSCOTT', 'name' => 'Scottsdale Airport', 'city' => 'Scottsdale', 'country' => 'US', 'is_major_hub' => true],
            
            // Europe
            ['icao' => 'EGLL', 'name' => 'London Heathrow Airport', 'city' => 'London', 'country' => 'UK', 'is_major_hub' => true],
            ['icao' => 'EGKB', 'name' => 'London Biggin Hill Airport', 'city' => 'London', 'country' => 'UK', 'is_major_hub' => true],
            ['icao' => 'LFPG', 'name' => 'Charles de Gaulle Airport', 'city' => 'Paris', 'country' => 'FR', 'is_major_hub' => true],
            ['icao' => 'LBG', 'name' => 'Paris Le Bourget Airport', 'city' => 'Paris', 'country' => 'FR', 'is_major_hub' => true],
            ['icao' => 'LSZH', 'name' => 'Zurich Airport', 'city' => 'Zurich', 'country' => 'CH', 'is_major_hub' => true],
            ['icao' => 'LSGS', 'name' => 'Sion Airport', 'city' => 'Sion', 'country' => 'CH', 'is_major_hub' => true],
            ['icao' => 'EDDM', 'name' => 'Munich Airport', 'city' => 'Munich', 'country' => 'DE', 'is_major_hub' => true],
            ['icao' => 'EDDF', 'name' => 'Frankfurt Airport', 'city' => 'Frankfurt', 'country' => 'DE', 'is_major_hub' => true],
            ['icao' => 'LIRF', 'name' => 'Leonardo da Vinci Airport', 'city' => 'Rome', 'country' => 'IT', 'is_major_hub' => true],
            ['icao' => 'LEMD', 'name' => 'Adolfo Suárez Madrid-Barajas Airport', 'city' => 'Madrid', 'country' => 'ES', 'is_major_hub' => true],
            
            // Middle East
            ['icao' => 'OMDB', 'name' => 'Dubai International Airport', 'city' => 'Dubai', 'country' => 'AE', 'is_major_hub' => true],
            ['icao' => 'OTHH', 'name' => 'Hamad International Airport', 'city' => 'Doha', 'country' => 'QA', 'is_major_hub' => true],
            ['icao' => 'OEJN', 'name' => 'King Abdulaziz International Airport', 'city' => 'Jeddah', 'country' => 'SA', 'is_major_hub' => true],
            
            // Asia
            ['icao' => 'VHHH', 'name' => 'Hong Kong International Airport', 'city' => 'Hong Kong', 'country' => 'HK', 'is_major_hub' => true],
            ['icao' => 'WSSS', 'name' => 'Singapore Changi Airport', 'city' => 'Singapore', 'country' => 'SG', 'is_major_hub' => true],
            ['icao' => 'RJTT', 'name' => 'Tokyo Haneda Airport', 'city' => 'Tokyo', 'country' => 'JP', 'is_major_hub' => true],
            
            // Maintenance Facilities (MROs)
            ['icao' => 'KMSN', 'name' => 'Dane County Regional Airport (Duncan Aviation)', 'city' => 'Madison', 'country' => 'US', 'is_major_hub' => false],
            ['icao' => 'KDAL', 'name' => 'Dallas Love Field (MRO Hub)', 'city' => 'Dallas', 'country' => 'US', 'is_major_hub' => false],
        ];

        foreach ($airports as $airport) {
            DB::table('airports')->insert($airport);
        }
    }
}