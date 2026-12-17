<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PindahkanBerkasKePrivat extends Command
{
    protected $signature = 'berkas:pindahkan-ke-privat';

    protected $description = 'Memindahkan berkas permohonan lama dari penyimpanan publik ke penyimpanan privat';

    public function handle(): int
    {
        $publik = Storage::disk('public');
        $privat = Storage::disk('local');
        $jumlah = 0;

        foreach ($publik->allFiles('dokumen') as $path) {
            $privat->writeStream($path, $publik->readStream($path));
            $publik->delete($path);
            $jumlah++;
        }

        $this->info("{$jumlah} berkas dipindahkan ke penyimpanan privat.");

        return self::SUCCESS;
    }
}
