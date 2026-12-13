<?php
declare(strict_types=1);

use App\Models\Anggota;
use App\Models\Buku;
use App\Services\Peminjaman;

require_once __DIR__ . '/vendor/autoload.php';

date_default_timezone_set('Asia/Jakarta');
$buku = new Buku('Laskar Pelangi');
$anggota = new Anggota('Andi');
$buku->touch();
$anggota->touch();

$layanan = new Peminjaman();
$baris = [
    'PERPUSTAKAAN | PBO 07',
    'Buku tercatat pada ' . $buku->getCreatedAt() . ' WIB',
    'Anggota tercatat pada ' . $anggota->getCreatedAt() . ' WIB',
    $layanan->pinjam($anggota, $buku),
];
$teks = implode(PHP_EOL, $baris) . PHP_EOL;
echo PHP_SAPI === 'cli' ? $teks : '<pre>' . htmlspecialchars($teks, ENT_QUOTES, 'UTF-8') . '</pre>';
