<?php

declare(strict_types=1);

require_once __DIR__ . '/Siswa.php';
require_once __DIR__ . '/Pertemuan.php';

class Kelas
{
    private string $namaKelas;
    private int $kapasitasMaksimal;

    /** @var Siswa[] */
    private array $daftarSiswa = [];

    /** @var Pertemuan[] */
    private array $daftarPertemuan = [];

    public function __construct(string $namaKelas = 'Kelas A', int $kapasitasMaksimal = 2)
    {
        $this->namaKelas = $namaKelas;
        $this->kapasitasMaksimal = max(1, $kapasitasMaksimal);
    }

    // Parameter bertipe Siswa, kapasitas maksimal 2 siswa
    public function tambahSiswa(Siswa $siswa): bool
    {
        if (count($this->daftarSiswa) >= $this->kapasitasMaksimal) {
            return false;
        }

        $this->daftarSiswa[] = $siswa;
        return true;
    }

    /**
     * Mengembalikan daftar nama siswa yang terdaftar, contoh: ['Andi']
     * @return string[]
     */
    public function daftarNama(): array
    {
        return array_map(
            static fn(Siswa $siswa): string => $siswa->getNama(),
            $this->daftarSiswa
        );
    }

    // Komposisi: Pertemuan dibuat dan dikelola langsung di dalam Kelas
    public function tambahPertemuan(string $tanggal, string $topik): void
    {
        $this->daftarPertemuan[] = new Pertemuan($tanggal, $topik);
    }
}
