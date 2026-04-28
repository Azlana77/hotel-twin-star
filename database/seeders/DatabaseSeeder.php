<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@twinstar.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+62 271 123456',
        ]);

        User::create([
            'name' => 'User Demo',
            'email' => 'user@twinstar.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '+62 812 3456 7890',
        ]);

        $rooms = [
            [
                'name' => 'Standard Room',
                'type' => 'Standard',
                'description' => 'Kamar standar yang nyaman dengan fasilitas lengkap. Dilengkapi dengan AC, TV layar datar, Wi-Fi gratis, dan kamar mandi dalam dengan air panas. Cocok untuk pelancong bisnis atau liburan singkat.',
                'price' => 350000,
                'capacity' => 2,
                'size' => 20,
                'facilities' => ['AC', 'TV', 'Wi-Fi', 'Kamar Mandi Dalam', 'Air Panas'],
                'status' => 'available',
            ],
            [
                'name' => 'Deluxe Room',
                'type' => 'Deluxe',
                'description' => 'Kamar deluxe yang luas dengan pemandangan kota. Dilengkapi dengan tempat tidur king size, AC, TV layar datar 42 inch, Wi-Fi gratis, minibar, dan kamar mandi mewah dengan bathtub.',
                'price' => 550000,
                'capacity' => 2,
                'size' => 30,
                'facilities' => ['AC', 'TV 42"', 'Wi-Fi', 'Minibar', 'Bathtub', 'City View', 'King Bed'],
                'status' => 'available',
            ],
            [
                'name' => 'Superior Room',
                'type' => 'Superior',
                'description' => 'Kamar superior dengan desain modern dan elegan. Fasilitas termasuk tempat tidur queen size, meja kerja, AC, TV kabel, Wi-Fi, dan kamar mandi dengan shower rain.',
                'price' => 450000,
                'capacity' => 2,
                'size' => 25,
                'facilities' => ['AC', 'TV Kabel', 'Wi-Fi', 'Meja Kerja', 'Rain Shower', 'Queen Bed'],
                'status' => 'available',
            ],
            [
                'name' => 'Family Room',
                'type' => 'Family',
                'description' => 'Kamar keluarga yang luas, ideal untuk keluarga dengan anak-anak. Dilengkapi dengan dua tempat tidur double, AC, TV layar datar, Wi-Fi, dan area duduk yang nyaman.',
                'price' => 750000,
                'capacity' => 4,
                'size' => 40,
                'facilities' => ['AC', 'TV', 'Wi-Fi', '2 Double Beds', 'Sofa', 'Kamar Mandi Dalam', 'Air Panas'],
                'status' => 'available',
            ],
            [
                'name' => 'Suite Room',
                'type' => 'Suite',
                'description' => 'Suite mewah dengan ruang tamu terpisah. Dilengkapi dengan tempat tidur king size premium, jacuzzi, TV 50 inch, minibar lengkap, dan pemandangan kota yang menakjubkan.',
                'price' => 1200000,
                'capacity' => 2,
                'size' => 55,
                'facilities' => ['AC', 'TV 50"', 'Wi-Fi', 'Jacuzzi', 'Minibar', 'Living Room', 'City View', 'King Bed', 'Bathrobe'],
                'status' => 'available',
            ],
            [
                'name' => 'Twin Room',
                'type' => 'Twin',
                'description' => 'Kamar dengan dua tempat tidur single yang cocok untuk teman atau rekan kerja. Dilengkapi dengan AC, TV, Wi-Fi, dan kamar mandi dalam.',
                'price' => 400000,
                'capacity' => 2,
                'size' => 22,
                'facilities' => ['AC', 'TV', 'Wi-Fi', '2 Single Beds', 'Kamar Mandi Dalam', 'Air Panas'],
                'status' => 'available',
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}
