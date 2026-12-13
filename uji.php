<?php
declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/editor/Praktikum-07.php';

function cek(bool $ok, string $tes): void
{
    if (!$ok) {
        throw new RuntimeException("Gagal - $tes");
    }
    echo "Lulus - $tes", PHP_EOL;
}

foreach (['', 'App\\Models\\'] as $prefix) {
    $trait = $prefix === '' ? 'Timestampable' : App\Traits\Timestampable::class;
    cek(trait_exists($trait), $trait);
    $kelasBuku = $prefix . 'Buku';
    $kelasAnggota = $prefix . 'Anggota';
    $buku = new $kelasBuku('Laskar Pelangi');
    $anggota = new $kelasAnggota('Andi');
    foreach ([$buku, $anggota] as $objek) {
        $kelas = get_class($objek);
        cek(in_array($trait, class_uses($objek), true), "$kelas memakai trait");
        cek($objek->getCreatedAt() === null, "$kelas awalnya null");
        $awal = date('Y-m-d H:i:s');
        $objek->touch();
        $waktu = $objek->getCreatedAt();
        cek(is_string($waktu) && $waktu >= $awal && $waktu <= date('Y-m-d H:i:s'), "$kelas mencatat waktu");
    }
}
$layanan = new App\Services\Peminjaman();
cek($layanan->pinjam($anggota, $buku) === 'Andi meminjam buku "Laskar Pelangi".', 'Simulasi peminjaman');
