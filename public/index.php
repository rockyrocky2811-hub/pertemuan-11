<?php

declare(strict_types=1);

require_once __DIR__ . '/src/SiswaRepository.php';

$repo = new SiswaRepository();
$pesan = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? 'tambah';

    try {
        if ($aksi === 'tambah') {
            $nis = trim((string) ($_POST['nis'] ?? ''));
            $nama = trim((string) ($_POST['nama'] ?? ''));

            if ($nis === '' || $nama === '') {
                $error = 'NIS dan Nama Siswa wajib diisi.';
            } else {
                $siswaBaru = new Siswa($nama, $nis);
                $repo->create($siswaBaru, 1);
                $pesan = 'Data siswa berhasil ditambahkan.';
            }
        } elseif ($aksi === 'hapus') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0 && $repo->delete($id)) {
                $pesan = 'Data siswa berhasil dihapus.';
            }
        }
    } catch (Throwable $e) {
        $error = 'Terjadi kesalahan: ' . $e->getMessage();
    }
}

$daftarSiswa = $repo->findAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar & Tambah Siswa - Manajemen Kelas</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 760px; margin: 32px auto; padding: 0 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background-color: #f4f6f8; }
        .form-row { margin-bottom: 10px; }
        label { display: inline-block; width: 90px; }
        input[type="text"] { padding: 6px 8px; width: 240px; }
        button { padding: 6px 12px; cursor: pointer; }
        .ok { color: #1b5e20; background: #e8f5e9; padding: 8px; margin-bottom: 12px; }
        .err { color: #b71c1c; background: #ffebee; padding: 8px; margin-bottom: 12px; }
    </style>
</head>
<body>
    <h1>Manajemen Data Siswa</h1>

    <?php if ($pesan !== ''): ?>
        <div class="ok"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="err"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <h2>Form Tambah Siswa</h2>
    <form method="post" action="">
        <input type="hidden" name="aksi" value="tambah">
        <div class="form-row">
            <label for="nis">NIS:</label>
            <input type="text" id="nis" name="nis" placeholder="Contoh: S002" required>
        </div>
        <div class="form-row">
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" placeholder="Contoh: Budi" required>
        </div>
        <button type="submit">Simpan Siswa</button>
    </form>

    <h2>Daftar Siswa</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($daftarSiswa)): ?>
                <tr><td colspan="4">Belum ada data siswa.</td></tr>
            <?php else: ?>
                <?php foreach ($daftarSiswa as $baris): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $baris['id'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $baris['nis'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $baris['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <form method="post" action="" style="display:inline;">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $baris['id'], ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" onclick="return confirm('Hapus siswa ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
