<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use Carbon\Carbon;

class AutoDonationTask extends Command
{
    protected $signature = 'app:auto-donation-task';
    protected $description = 'Pindah barang jual ke donasi otomatis';

    public function handle()
    {
        $batasWaktu = Carbon::now()->subMonths(3);
        $products = Product::where('type', '!=', 'donation')
                           ->where('created_at', '<=', $batasWaktu)
                           ->get();

        foreach ($products as $product) {
            $product->update([
                'type' => 'donation',
                'price' => 0
            ]);

            if ($product->user) {
                $product->user->notify(new \App\Notifications\InfoDonasi([
                    'title'   => 'Update Barang',
                    'pesan'   => "Barang '{$product->name}' kamu sudah otomatis jadi donasi karena sudah 3 bulan",
                    'lokasi'  => 'Halaman Profile',
                    'tanggal' => now()->format('d M Y'),
                    'jam'     => now()->format('H:i')
                ]));
            }
        }

        $this->info($products->count() . " barang berhasil dipindahkan");
    }
}