<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Anggota;
use App\Models\Buku;
use App\Traits\Timestampable;

class Peminjaman
{
    use Timestampable;

    /** @var list<array{anggota: string, buku: string, tanggal: string}> */
    private array $catatan = [];

    public function __construct()
    {
        $this->touch();
    }

    public function pinjam(Anggota $anggota, Buku $buku): bool
    {
        if (!$buku->tersedia) {
            return false;
        }

        $buku->tersedia = false;
        $this->catatan[] = [
            'anggota' => $anggota->nama,
            'buku'    => $buku->judul,
            'tanggal' => date('Y-m-d H:i:s'),
        ];

        return true;
    }

    public function kembalikan(Buku $buku): void
    {
        $buku->tersedia = true;
    }

    /** @return list<array{anggota: string, buku: string, tanggal: string}> */
    public function getCatatan(): array
    {
        return $this->catatan;
    }
}
