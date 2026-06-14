<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed user demo (aman dijalankan berkali-kali)
        DB::table('users')->updateOrInsert(
            ['email' => 'demo@busgo.com'],
            [
                'name'       => 'Demo User',
                'password'   => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Seed jadwal bus (sama persis dengan data di Flutter)
        $jadwal = [
            [
                'kota_asal'      => 'Jakarta',
                'kota_tujuan'    => 'Solo',
                'terminal'       => 'Terminal Tirtonadi',
                'jam_berangkat'  => '14:00',
                'jam_tiba'       => '14:30',
                'travel_time'    => '30 min',
                'tanggal_label'  => '25 Mar, 12:30 PM',
                'harga'          => 150000,
                'total_kursi'    => 20,
            ],
            [
                'kota_asal'      => 'Bandung',
                'kota_tujuan'    => 'Semarang',
                'terminal'       => 'Terminal Terboyo',
                'jam_berangkat'  => '15:00',
                'jam_tiba'       => '15:45',
                'travel_time'    => '45 min',
                'tanggal_label'  => '25 Mar, 01:00 PM',
                'harga'          => 120000,
                'total_kursi'    => 20,
            ],
            [
                'kota_asal'      => 'Surabaya',
                'kota_tujuan'    => 'Bali',
                'terminal'       => 'Terminal Ubung',
                'jam_berangkat'  => '16:00',
                'jam_tiba'       => '17:00',
                'travel_time'    => '60 min',
                'tanggal_label'  => '25 Mar, 02:00 PM',
                'harga'          => 200000,
                'total_kursi'    => 20,
            ],
            [
                'kota_asal'      => 'Jambi',
                'kota_tujuan'    => 'Salatiga',
                'terminal'       => 'Terminal Rimbo Bujang',
                'jam_berangkat'  => '17:00',
                'jam_tiba'       => '09:50',
                'travel_time'    => '2d 5h 50 min',
                'tanggal_label'  => '15 Mei, 17:00 PM',
                'harga'          => 1150000,
                'total_kursi'    => 20,
            ],
             [
                'kota_asal'      => 'Cikarang',
                'kota_tujuan'    => 'Bekasi',
                'terminal'       => 'Terminal Baranangsiang',
                'jam_berangkat'  => '17:00',
                'jam_tiba'       => '18:50',
                'travel_time'    => '1h 50 min',
                'tanggal_label'  => '25 Mar, 17:00 PM',
                'harga'          => 150000,
                'total_kursi'    => 20,
            ],
             [
                'kota_asal'      => 'Wonosobo',
                'kota_tujuan'    => 'Yogyakarta',
                'terminal'       => 'Terminal mendolo',
                'jam_berangkat'  => '15:00',
                'jam_tiba'       => '18:10',
                'travel_time'    => '3h 10min',
                'tanggal_label'  => '25 Mar, 17:00 PM',
                'harga'          => 250000,
                'total_kursi'    => 20,
            ],
             [
                'kota_asal'      => 'Palembang',
                'kota_tujuan'    => 'jambi',
                'terminal'       => 'Terminal Baru',
                'jam_berangkat'  => '17:00',
                'jam_tiba'       => '07:50',
                'travel_time'    => '14h 50min',
                'tanggal_label'  => '25 Mar, 17:00 PM',
                'harga'          => 350000,
                'total_kursi'    => 20,
            ],
             [
                'kota_asal'      => 'Salatiga',
                'kota_tujuan'    => 'Purwodadi',
                'terminal'       => 'Terminal Bawen',
                'jam_berangkat'  => '06:00',
                'jam_tiba'       => '07:10',
                'travel_time'    => '1h 10min',
                'tanggal_label'  => '17 Sept, 07:10 PM',
                'harga'          => 50000,
                'total_kursi'    => 20,
            ],
             [
                'kota_asal'      => 'Bandung',
                'kota_tujuan'    => 'Purwokerto',
                'terminal'       => 'Terminal Deksawisnu',
                'jam_berangkat'  => '14:00',
                'jam_tiba'       => '20:50',
                'travel_time'    => '6h 50min',
                'tanggal_label'  => '10 Februari, 14:00 PM',
                'harga'          => 350000,
                'total_kursi'    => 20,
            ],
             [
                'kota_asal'      => 'Surabaya',
                'kota_tujuan'    => 'Pati',
                'terminal'       => 'Terminal Gandong',
                'jam_berangkat'  => '12:00',
                'jam_tiba'       => '17:20',
                'travel_time'    => '5h 20min',
                'tanggal_label'  => '29 Nov, 12:00 PM',             
                'harga'          => 250000,
                'total_kursi'    => 20,
            ],
        ];

        foreach ($jadwal as $j) {
            DB::table('jadwal_bus')->updateOrInsert(
                [
                    'kota_asal'     => $j['kota_asal'],
                    'kota_tujuan'   => $j['kota_tujuan'],
                    'jam_berangkat' => $j['jam_berangkat'],
                ],
                array_merge($j, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
