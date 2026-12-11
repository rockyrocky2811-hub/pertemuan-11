<?php

declare(strict_types=1);

class Pertemuan
{
    private string $tanggal;
    private string $topik;

    public function __construct(string $tanggal, string $topik)
    {
        $this->tanggal = $tanggal;
        $this->topik = $topik;
    }

    public function getTopik(): string
    {
        return $this->topik;
    }

    public function getTanggal(): string
    {
        return $this->tanggal;
    }
}
