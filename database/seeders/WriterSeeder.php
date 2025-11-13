<?php

namespace Database\Seeders;

use App\Models\Writer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WriterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // inset bisa consisting of array
        Writer::insert([
            [
                'name' => 'Stevie Adrian',
                'specialty' => 'Spesialis Software Engineer',
                'photo' => 'stevie.png'
            ],
            [
                'name' => 'Mouse ganteng',
                'specialty' => 'Spesialis UI/UX',
                'photo' => 'mouse.png'
            ],
            [
                'name' => 'Hello bandung',
                'specialty' => 'Spesialis dinosaurus',
                'photo' => 'bandung.png'
            ]
        ]);
    }
}
