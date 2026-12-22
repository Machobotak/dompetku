<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Isi 1 akun demo, 6 kategori, dan 30 transaksi.
     *
     * Aman dijalankan berulang: data yang sudah ada tidak dibuat dobel.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@dompetku.test'],
            ['name' => 'Akun Demo', 'password' => 'password'],
        );

        if ($user->transactions()->exists()) {
            return;
        }

        foreach ($this->categories() as $category) {
            $savedCategory = $user->categories()->firstOrCreate(
                ['name' => $category['name']],
                ['type' => $category['type'], 'color' => $category['color']],
            );

            foreach ($category['transactions'] as [$daysAgo, $amount, $note]) {
                $user->transactions()->create([
                    'category_id' => $savedCategory->id,
                    'amount' => $amount,
                    'date' => today()->subDays($daysAgo),
                    'note' => $note,
                ]);
            }
        }
    }

    /**
     * Data kategori, dengan transaksi berformat [berapa hari lalu, nominal, catatan].
     *
     * @return list<array{name: string, type: string, color: string, transactions: list<array{int, int, string|null}>}>
     */
    private function categories(): array
    {
        return [
            ['name' => 'Uang Saku', 'type' => 'income', 'color' => '#22C55E', 'transactions' => [
                [80, 1500000, 'Kiriman bulanan'],
                [50, 1500000, 'Kiriman bulanan'],
                [20, 1500000, 'Kiriman bulanan'],
            ]],
            ['name' => 'Freelance', 'type' => 'income', 'color' => '#3B82F6', 'transactions' => [
                [65, 400000, 'Desain poster acara'],
                [35, 750000, 'Landing page UMKM'],
                [8, 500000, 'Revisi website'],
            ]],
            ['name' => 'Makan', 'type' => 'expense', 'color' => '#F97316', 'transactions' => [
                [78, 25000, 'Nasi padang'],
                [70, 18000, 'Ayam geprek'],
                [61, 150000, 'Belanja mingguan'],
                [48, 22000, 'Mie ayam'],
                [40, 135000, 'Belanja mingguan'],
                [27, 20000, null],
                [15, 160000, 'Belanja mingguan'],
                [6, 28000, 'Makan siang di kampus'],
                [1, 17000, 'Bubur ayam'],
            ]],
            ['name' => 'Transportasi', 'type' => 'expense', 'color' => '#EAB308', 'transactions' => [
                [76, 30000, 'Bensin'],
                [58, 30000, 'Bensin'],
                [42, 85000, 'Servis motor'],
                [24, 35000, 'Bensin'],
                [10, 15000, 'Ojek online'],
                [3, 35000, 'Bensin'],
            ]],
            ['name' => 'Kuliah', 'type' => 'expense', 'color' => '#8B5CF6', 'transactions' => [
                [73, 120000, 'Buku pemrograman web'],
                [54, 25000, 'Print laporan'],
                [30, 100000, 'Paket internet'],
                [12, 45000, 'Print dan jilid makalah'],
            ]],
            ['name' => 'Hiburan', 'type' => 'expense', 'color' => '#EC4899', 'transactions' => [
                [68, 50000, 'Nonton bioskop'],
                [45, 55000, 'Langganan musik'],
                [33, 40000, 'Nongkrong'],
                [17, 55000, 'Langganan musik'],
                [4, 45000, 'Nongkrong'],
            ]],
        ];
    }
}
