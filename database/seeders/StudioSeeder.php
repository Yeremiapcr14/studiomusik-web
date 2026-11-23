<?php

namespace Database\Seeders;

use App\Models\Studio;
use Illuminate\Database\Seeder;

class StudioSeeder extends Seeder
{
    public function run(): void
    {
        $studios = [
            [
                'name' => 'Studio A — Amplify',
                'slug' => 'studio-a-amplify',
                'type' => 'Studio band',
                'badge' => 'Tersedia',
                'description' => 'Cocok untuk band yang butuh ruang luas dan peralatan lengkap.',
                'capacity' => 8,
                'facilities' => ['AC', 'Wi-Fi'],
                'equipment' => ['Drum Pearl', 'Marshall', 'Yamaha PA'],
                'price_per_hour' => 80000,
                'image' => 'images/studios/studio-a.jpg',
            ],
            [
                'name' => 'Studio B — Rhythm',
                'slug' => 'studio-b-rhythm',
                'type' => 'Studio latihan',
                'badge' => 'Tersedia',
                'description' => 'Ruang latihan nyaman untuk duo atau trio.',
                'capacity' => 4,
                'facilities' => ['AC', 'Wi-Fi'],
                'equipment' => ['Drum Yamaha', 'Roland', 'Mixer 8 ch'],
                'price_per_hour' => 80000,
                'image' => 'images/studios/studio-b.jpg',
            ],
            [
                'name' => 'Studio C — Session',
                'slug' => 'studio-c-session',
                'type' => 'Studio premium',
                'badge' => 'Tersedia',
                'description' => 'Ideal untuk sesi rekaman dan latihan intensif.',
                'capacity' => 8,
                'facilities' => ['AC', 'Wi-Fi', 'Rekaman stereo'],
                'equipment' => ['Drum Tama', 'Fender'],
                'price_per_hour' => 80000,
                'image' => 'images/studios/studio-c.jpg',
            ],
        ];

        foreach ($studios as $data) {
            // updateOrCreate: data lama diperbarui, tidak digandakan
            Studio::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
