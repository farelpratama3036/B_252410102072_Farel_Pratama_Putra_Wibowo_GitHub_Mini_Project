<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $client = User::create([
            'name' => 'Budi Klien', 'email' => 'budi@example.com',
            'password' => 'password123', 'role' => 'client',
        ]);
        $dewi = User::create([
            'name' => 'Dewi Developer', 'email' => 'dewi@example.com',
            'password' => 'password123', 'role' => 'developer',
        ]);
        $eko = User::create([
            'name' => 'Eko Developer', 'email' => 'eko@example.com',
            'password' => 'password123', 'role' => 'developer',
        ]);

        $toko = $client->projects()->create([
            'title' => 'Website Toko Online',
            'description' => 'Katalog produk dan keranjang belanja.',
            'category' => 'Web', 'budget' => 5000000, 'deadline' => now()->addDays(14),
        ]);
        $client->projects()->create([
            'title' => 'Aplikasi Absensi Mobile',
            'description' => 'Absensi karyawan dengan QR code.',
            'category' => 'Mobile', 'budget' => 8000000, 'deadline' => now()->addDays(21),
        ]);

        $toko->bids()->create([
            'developer_id' => $dewi->id, 'price' => 4500000, 'duration_days' => 20,
            'proposal' => 'Saya berpengalaman membuat toko online dengan Laravel.',
        ]);
        $toko->bids()->create([
            'developer_id' => $eko->id, 'price' => 4800000, 'duration_days' => 15,
            'proposal' => 'Bisa selesai lebih cepat dengan desain responsif.',
        ]);
    }
}