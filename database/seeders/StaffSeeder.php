<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        if (Staff::query()->exists()) {
            return;
        }

        $samples = [
            [
                'nama'    => 'Budi Santoso',
                'pangkat' => 'Manager',
                'telp'    => '081234567801',
                'daerah'  => 'Bandung',
                'shift'   => 'Shift Pagi',
                'jam'     => '08.00 - 16.00',
            ],
            [
                'nama'    => 'Siti Aminah',
                'pangkat' => 'Chef',
                'telp'    => '081234567802',
                'daerah'  => 'Jakarta Selatan',
                'shift'   => 'Shift Siang',
                'jam'     => '12.00 - 20.00',
            ],
            [
                'nama'    => 'Andi Pratama',
                'pangkat' => 'Barista',
                'telp'    => '081234567803',
                'daerah'  => 'Bandung',
                'shift'   => 'Shift Malam',
                'jam'     => '16.00 - 24.00',
            ],
        ];

        foreach ($samples as $sample) {
            Staff::create($sample);
        }
    }
}