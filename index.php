<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Kelas.php';
require_once __DIR__ . '/src/Siswa.php';

$kelas = new Kelas('X RPL 1', 2);
$andi = new Siswa('Andi', 'S001');

$kelas->tambahSiswa($andi);

// Output: ['Andi']
print_r($kelas->daftarNama());
