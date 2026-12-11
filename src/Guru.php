<?php

declare(strict_types=1);

require_once __DIR__ . '/Pengguna.php';

class Guru extends Pengguna
{
    private string $nip;

    public function __construct(string $nama, string $nip = '', string $email = '')
    {
        parent::__construct($nama, $email);
        $this->nip = $nip;
    }

    public function getNip(): string
    {
        return $this->nip;
    }
}
