<?php
/* =====================================================================
   Data kartu "Mengenal Huruf" (26 kartu / slot).
   Tabel `huruf_item` dibuat dan diisi otomatis saat pertama dipakai,
   jadi tidak perlu membuat tabel manual di phpMyAdmin.
   Dipakai oleh: murid/BelajarHuruf.php dan operator/kelola_huruf.php
   ===================================================================== */

// Isi bawaan (sama dengan data lama di BelajarHuruf.php)
function huruf_default(): array {
    $kata = ['Apel','Bola','Celana','Donat','Elang','Foto','Gajah','Harimau','Ikan','Jambu','Kucing','Lumba','Mobil',
             'Nanas','Obor','Pisang',"Qur'an",'Rusa','Sapi','Topi','Uang','Vas','Wortel','Xilofon','Yoyo','Zebra'];
    $out = [];
    foreach ($kata as $i => $k) {
        $out[] = ['urutan' => $i + 1, 'huruf' => chr(65 + $i), 'kata' => $k, 'gambar' => 'gambar/' . strtolower($k) . '.jpeg'];
    }
    return $out;
}

// Buat tabel kalau belum ada, lalu isi 26 kartu bawaan kalau masih kosong
function huruf_siapkan(PDO $pdo): void {
    $pdo->exec('CREATE TABLE IF NOT EXISTS huruf_item (
        id INT AUTO_INCREMENT PRIMARY KEY,
        urutan INT NOT NULL,
        huruf VARCHAR(4) NOT NULL,
        kata VARCHAR(60) NOT NULL,
        gambar VARCHAR(255) NOT NULL DEFAULT "",
        UNIQUE KEY uq_urutan (urutan)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

    $n = (int) $pdo->query('SELECT COUNT(*) FROM huruf_item')->fetchColumn();
    if ($n === 0) {
        $ins = $pdo->prepare('INSERT INTO huruf_item (urutan, huruf, kata, gambar) VALUES (?, ?, ?, ?)');
        foreach (huruf_default() as $d) $ins->execute([$d['urutan'], $d['huruf'], $d['kata'], $d['gambar']]);
    }
}

// Semua baris mentah (dipakai halaman operator)
function huruf_baris(PDO $pdo): array {
    huruf_siapkan($pdo);
    return $pdo->query('SELECT * FROM huruf_item ORDER BY urutan')->fetchAll();
}

// Bentuk siap pakai untuk kartu murid: [{huruf, word, img}, ...]
function huruf_ambil(PDO $pdo): array {
    $out = [];
    foreach (huruf_baris($pdo) as $r) {
        $out[] = ['huruf' => $r['huruf'], 'word' => $r['kata'], 'img' => $r['gambar']];
    }
    return $out;
}