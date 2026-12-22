<?php
/* =====================================================================
   Data kartu "Mengenal Angka" (angka 1-30): nama objek + gambar tiap angka.
   Tabel `angka_item` dibuat dan diisi otomatis saat pertama dipakai,
   jadi tidak perlu membuat tabel manual di phpMyAdmin.
   Dipakai oleh: murid/BelajarAngka.php dan operator/kelola_angka.php
   ===================================================================== */

// Isi bawaan (sama dengan data lama di BelajarAngka.php)
function angka_default(): array {
    $kata = ['Vas','Kucing','Donat','Bola','Topi','Apel','Pisang','Ikan','Mobil','Jambu','Wortel','Celana','Nanas','Zebra','Sapi',
             'Foto','Apel','Gajah','Yoyo','Uang','Rusa','Obor','Lumba','Elang','Harimau','Xilofon',"Qur'an",'Bola','Donat','Pisang'];
    $out = [];
    foreach ($kata as $i => $k) {
        $out[] = ['urutan' => $i + 1, 'kata' => $k, 'gambar' => 'gambar/' . strtolower($k) . '.jpeg'];
    }
    return $out;
}

// Buat tabel kalau belum ada, lalu isi 30 kartu bawaan kalau masih kosong
function angka_siapkan(PDO $pdo): void {
    $pdo->exec('CREATE TABLE IF NOT EXISTS angka_item (
        id INT AUTO_INCREMENT PRIMARY KEY,
        urutan INT NOT NULL,
        kata VARCHAR(60) NOT NULL,
        gambar VARCHAR(255) NOT NULL DEFAULT "",
        UNIQUE KEY uq_urutan (urutan)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

    $n = (int) $pdo->query('SELECT COUNT(*) FROM angka_item')->fetchColumn();
    if ($n === 0) {
        $ins = $pdo->prepare('INSERT INTO angka_item (urutan, kata, gambar) VALUES (?, ?, ?)');
        foreach (angka_default() as $d) $ins->execute([$d['urutan'], $d['kata'], $d['gambar']]);
    }
}

// Semua baris mentah (dipakai halaman operator)
function angka_baris(PDO $pdo): array {
    angka_siapkan($pdo);
    return $pdo->query('SELECT * FROM angka_item ORDER BY urutan')->fetchAll();
}

// Bentuk siap pakai untuk kartu murid: [[nama, gambar], ...] (angka 1 = indeks 0)
function angka_ambil(PDO $pdo): array {
    $out = [];
    foreach (angka_baris($pdo) as $r) $out[] = [$r['kata'], $r['gambar']];
    return $out;
}