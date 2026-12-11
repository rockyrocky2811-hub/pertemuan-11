<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Siswa.php';

class SiswaRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    // CREATE
    public function create(Siswa $siswa, ?int $kelasId = 1): int
    {
        $sql = 'INSERT INTO siswa (kelas_id, nis, nama, email) VALUES (:kelas_id, :nis, :nama, :email)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':kelas_id' => $kelasId,
            ':nis' => $siswa->getNis(),
            ':nama' => $siswa->getNama(),
            ':email' => null,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    // READ ALL
    /**
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT id, kelas_id, nis, nama, email, dibuat_pada FROM siswa ORDER BY id ASC');
        return $stmt->fetchAll();
    }

    // READ BY ID
    /**
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, kelas_id, nis, nama, email, dibuat_pada FROM siswa WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    // UPDATE
    public function update(int $id, string $nis, string $nama, ?string $email = null): bool
    {
        $sql = 'UPDATE siswa SET nis = :nis, nama = :nama, email = :email WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':nis' => $nis,
            ':nama' => $nama,
            ':email' => $email,
        ]);
    }

    // DELETE
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM siswa WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    // RENTAN SQL INJECTION (Jangan digunakan di produksi)
    /**
     * @return array<int, array<string, mixed>>
     */
    public function cariRentanSqlInjection(string $nisInput): array
    {
        $sql = "SELECT id, nis, nama FROM siswa WHERE nis = '" . $nisInput . "'";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    // AMAN DENGAN PDO PREPARED STATEMENT
    /**
     * @return array<int, array<string, mixed>>
     */
    public function cariAmanDenganPdo(string $nisInput): array
    {
        $sql = 'SELECT id, nis, nama FROM siswa WHERE nis = :nis';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':nis' => $nisInput]);
        return $stmt->fetchAll();
    }
}
