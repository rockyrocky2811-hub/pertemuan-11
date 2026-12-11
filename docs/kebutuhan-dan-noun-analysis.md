# Narasi Kebutuhan & Noun Analysis

## 1. Narasi Kebutuhan (±150 Kata)
Dalam sebuah aplikasi manajemen sekolah, sistem mengelola data **Pengguna** yang terbagi menjadi peran **Guru** dan **Siswa**, serta mengatur **Kelas** yang dibimbing oleh seorang guru. Setiap **Kelas** memiliki kapasitas maksimal tertentu dan menampung daftar **Siswa** yang terdaftar (misalnya menampung 2 siswa pada skenario awal). Guru dapat melakukan tindakan **tambahSiswa** dengan memasukkan objek bertipe **Siswa** ke dalam **Kelas**, selama kuota kelas belum penuh. Sistem juga menyediakan fitur **daftarNama()** pada **Kelas** untuk mengembalikan daftar nama siswa yang terdaftar, seperti `['Andi']` ketika baru satu siswa yang ditambahkan. Selain itu, terdapat antarmuka atau kontrak **DapatAbsen** yang direalisasikan oleh **Siswa** untuk mencatat status kehadiran pada setiap **Pertemuan**. **Kelas** memiliki relasi komposisi atau agregasi terhadap **Pertemuan** dan **Siswa** sesuai kebutuhan siklus hidup data agar pengelolaan akademik berjalan rapi dan terstruktur.

## 2. Noun Analysis
- **Class / Interface Terpilih:**
  1. `Pengguna` (Superclass)
  2. `Siswa` (Subclass dari `Pengguna`, mengimplementasikan `DapatAbsen`)
  3. `Guru` (Subclass dari `Pengguna`)
  4. `DapatAbsen` (Interface)
  5. `Kelas` (Agregasi dengan `Siswa`, Komposisi dengan `Pertemuan`)
  6. `Pertemuan` (Entitas sesi belajar milik `Kelas`)
