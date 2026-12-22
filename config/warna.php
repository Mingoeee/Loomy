<?php
/* =====================================================================
   Data "Belajar Warna" (18 warna, tampil 6 per slide): nama + warna kotak.
   Tabel `warna_item` dibuat dan diisi otomatis saat pertama dipakai,
   jadi tidak perlu membuat tabel manual di phpMyAdmin.
   Dipakai oleh: murid/BelajarWarna.php dan operator/kelola_warna.php
   ===================================================================== */

// Isi bawaan (sama dengan data lama di BelajarWarna.php): [nama, warna, warna tepi]
function warna_default(): array {
    $d = [
        ['Hitam','#2b3335','#161b1c'], ['Merah','#ff5252','#c13a3a'], ['Hijau','#26a69a','#0b6b60'],
        ['Oranye','#ffa726','#f4511e'], ['Ungu','#ab47bc','#6a1b9a'], ['Biru','#42a5f5','#1565c0'],
        ['Kuning','#ffeb3b','#e0b800'], ['Putih','#ffffff','#b9b9b9'], ['Merah Muda','#f8a5c2','#d9567f'],
        ['Cokelat','#8d5a3b','#5a3720'], ['Abu-abu','#9e9e9e','#6b6b6b'], ['Biru Muda','#81d4fa','#2b9bd6'],
        ['Hijau Muda','#9ccc65','#5f8f2a'], ['Emas','#d4af37','#9a7b17'], ['Perak','#c0c0c0','#8a8a8a'],
        ['Krem','#f5e6c4','#cdb98a'], ['Marun','#800020','#4d0013'], ['Tosca','#1de9d6','#0aa89a'],
    ];
    $out = [];
    foreach ($d as $i => $r) $out[] = ['urutan' => $i + 1, 'kata' => $r[0], 'warna' => $r[1], 'tepi' => $r[2]];
    return $out;
}

// Warna garis tepi otomatis: warna yang dipilih dibuat sedikit lebih gelap
function warna_tepi(string $hex): string {
    $h = ltrim($hex, '#');
    $r = hexdec(substr($h, 0, 2)); $g = hexdec(substr($h, 2, 2)); $b = hexdec(substr($h, 4, 2));
    return sprintf('#%02x%02x%02x', (int) round($r * .75), (int) round($g * .75), (int) round($b * .75));
}

// Buat tabel kalau belum ada, lalu isi 18 warna bawaan kalau masih kosong
function warna_siapkan(PDO $pdo): void {
    $pdo->exec('CREATE TABLE IF NOT EXISTS warna_item (
        id INT AUTO_INCREMENT PRIMARY KEY,
        urutan INT NOT NULL,
        kata VARCHAR(40) NOT NULL,
        warna VARCHAR(7) NOT NULL,
        tepi VARCHAR(7) NOT NULL,
        UNIQUE KEY uq_urutan (urutan)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

    $n = (int) $pdo->query('SELECT COUNT(*) FROM warna_item')->fetchColumn();
    if ($n === 0) {
        $ins = $pdo->prepare('INSERT INTO warna_item (urutan, kata, warna, tepi) VALUES (?, ?, ?, ?)');
        foreach (warna_default() as $d) $ins->execute([$d['urutan'], $d['kata'], $d['warna'], $d['tepi']]);
    }
}

// Semua baris mentah (dipakai halaman operator)
function warna_baris(PDO $pdo): array {
    warna_siapkan($pdo);
    return $pdo->query('SELECT * FROM warna_item ORDER BY urutan')->fetchAll();
}

// Bentuk siap pakai untuk halaman murid: slide berisi 6 warna [{name,color,border}, ...]
function warna_ambil(PDO $pdo): array {
    $items = [];
    foreach (warna_baris($pdo) as $r) $items[] = ['name' => $r['kata'], 'color' => $r['warna'], 'border' => $r['tepi']];
    return array_chunk($items, 6);
}