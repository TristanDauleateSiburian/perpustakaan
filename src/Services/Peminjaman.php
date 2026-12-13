<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Anggota;
use App\Models\Buku;

class Peminjaman
{
    public function pinjam(Anggota $anggota, Buku $buku): string
    {
        return sprintf('%s meminjam buku "%s".', $anggota->nama, $buku->judul);
    }
}
