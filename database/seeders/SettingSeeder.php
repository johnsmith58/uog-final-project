<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::insert([
            [
                'id' => Str::uuid(),
                'key' => 'booking_reminder',
                'value' => json_encode([
                    [
                        'uuid' => Str::uuid(),
                        'before_duration' => 1,
                        'duration_type' => 'day' //day, hour, minute
                    ],
                    [
                        'uuid' => Str::uuid(),
                        'before_duration' => 2,
                        'duration_type' => 'day' //day, hour, minute
                    ],
                    [
                        'uuid' => Str::uuid(),
                        'before_duration' => 3,
                        'duration_type' => 'day' //day, hour, minute
                    ]
                ])
            ]
        ]);
    }
}
