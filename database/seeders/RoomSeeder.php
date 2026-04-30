<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = [
            ['room_number' => '101', 'floor' => 1, 'type' => 'single', 'capacity' => 1, 'monthly_rate' => 4500, 'status' => 'available'],
            ['room_number' => '102', 'floor' => 1, 'type' => 'double', 'capacity' => 2, 'monthly_rate' => 3500, 'status' => 'available'],
            ['room_number' => '201', 'floor' => 2, 'type' => 'shared', 'capacity' => 4, 'monthly_rate' => 2500, 'status' => 'available'],
            ['room_number' => '202', 'floor' => 2, 'type' => 'double', 'capacity' => 2, 'monthly_rate' => 3800, 'status' => 'available'],
            ['room_number' => '301', 'floor' => 3, 'type' => 'single', 'capacity' => 1, 'monthly_rate' => 5000, 'status' => 'under maintenance'],
        ];

        foreach ($rooms as $room) {
            Room::updateOrCreate(['room_number' => $room['room_number']], $room);
        }
    }
}
