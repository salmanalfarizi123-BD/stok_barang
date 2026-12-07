<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@smartstock.test'],
            [
                'name' => 'Admin Gudang',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'owner@smartstock.test'],
            [
                'name' => 'Pemilik Usaha',
                'password' => Hash::make('password'),
                'role' => 'owner',
            ]
        );

        // kode, nama, kategori, satuan, rata-rata keluar/hari, tren/hari, stok_minimum, restock rutin?
        $data = [
            ['BRG-001', 'Beras Premium 5kg', 'Sembako', 'sak', 12, 0.08, 30, true],
            ['BRG-002', 'Minyak Goreng 2L', 'Sembako', 'botol', 18, 0.00, 40, true],
            ['BRG-003', 'Gula Pasir 1kg', 'Sembako', 'pak', 15, -0.05, 30, true],
            ['BRG-004', 'Mie Instan Goreng', 'Makanan', 'bungkus', 40, 0.15, 80, true],
            ['BRG-005', 'Air Mineral 600ml', 'Minuman', 'botol', 35, 0.10, 70, false],
            ['BRG-006', 'Sabun Mandi Cair', 'Kebutuhan Rumah', 'botol', 6, 0.01, 12, true],
            ['BRG-007', 'Deterjen Bubuk 800g', 'Kebutuhan Rumah', 'pak', 8, 0.00, 15, false],
            ['BRG-008', 'Kopi Sachet', 'Minuman', 'renceng', 22, 0.06, 45, true],
        ];

        mt_srand(42);
        $days = 90;
        $rows = [];

        foreach ($data as [$kode, $nama, $kat, $sat, $base, $trend, $min, $restock]) {
            $item = Item::firstOrCreate(
                ['kode' => $kode],
                [
                    'nama' => $nama,
                    'kategori' => $kat,
                    'satuan' => $sat,
                    'stok' => 0,
                    'stok_minimum' => $min,
                ]
            );

            // Cegah penambahan transaksi duplikat jika item sudah pernah di-seed
            if (! $item->wasRecentlyCreated) {
                continue;
            }

            $stok = 0;
            $start = now()->subDays($days - 1)->startOfDay();

            $initial = $base * 30;
            $rows[] = $this->row($item->id, $admin->id, 'in', $initial, $start, 'Stok awal');
            $stok += $initial;

            for ($d = 0; $d < $days; $d++) {
                $date = $start->copy()->addDays($d);

                // restock tiap 14 hari; barang non-rutin berhenti restock setelah hari ke-70
                if ($d > 0 && $d % 14 === 0 && ($restock || $d < 70)) {
                    $qty = (int) round($base * 14);
                    $rows[] = $this->row($item->id, $admin->id, 'in', $qty, $date, 'Pembelian dari supplier');
                    $stok += $qty;
                }

                $mean = max(0, $base + $trend * $d);
                $out = (int) round($mean + mt_rand(-40, 40) / 100 * $mean);
                $out = min($out, $stok);

                if ($out > 0) {
                    $rows[] = $this->row($item->id, $admin->id, 'out', $out, $date, 'Penjualan harian');
                    $stok -= $out;
                }
            }

            $item->update(['stok' => $stok]);
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            StockTransaction::insert($chunk);
        }
    }

    private function row(int $itemId, int $userId, string $type, int $qty, $date, string $note): array
    {
        return [
            'item_id' => $itemId,
            'user_id' => $userId,
            'type' => $type,
            'quantity' => $qty,
            'transaction_date' => $date->toDateString(),
            'note' => $note,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}