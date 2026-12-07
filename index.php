<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Models\Anggota;
use App\Models\Buku;
use App\Services\Peminjaman;

$buku1 = new Buku('Pemrograman Berorientasi Objek dengan PHP', 'Valentina Febyola Kurniawaty');
$anggota1 = new Anggota('Valentina Febyola Kurniawaty', '24.24.033026');
$layananPinjam = new Peminjaman();

echo $buku1->info() . "\n";
echo $anggota1->info() . "\n\n";

if ($layananPinjam->pinjam($anggota1, $buku1)) {
    echo "Berhasil meminjam buku: {$buku1->judul} oleh {$anggota1->nama}\n";
}

echo $buku1->info() . "\n";
