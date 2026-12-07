<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Timestampable;

class Buku
{
    use Timestampable;

    public function __construct(
        public string $judul,
        public string $penulis = '',
        public bool $tersedia = true,
    ) {
        $this->touch();
    }

    public function info(): string
    {
        $status = $this->tersedia ? 'Tersedia' : 'Dipinjam';
        $waktu = $this->getCreatedAt() ?? '-';
        $penulisText = $this->penulis !== '' ? " | Penulis: {$this->penulis}" : '';

        return "Buku: {$this->judul}{$penulisText} | Status: {$status} | Dibuat: {$waktu}";
    }
}
