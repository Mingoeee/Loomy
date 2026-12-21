<?php
/* murid/simpan_kuis.php - menerima hasil kuis dari murid/kuis.php (JSON) dan menyimpannya.
   Penilaian dihitung ULANG di server dari kunci jawaban di database (tidak mempercayai nilai dari browser). */
require_once __DIR__ . '/../config/koneksi.php';
header('Content-Type: application/json; charset=utf-8');
function keluar($kode, $pesan, $extra = []) {
    http_response_code($kode);
    echo json_encode(['ok' => $kode === 200, 'pesan' => $pesan] + $extra, JSON_UNESCAPED_UNICODE);
    exit;
}
if (!is_post()) keluar(405, 'Metode tidak diizinkan.');
$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) keluar(400, 'Data tidak valid.');
if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($in['csrf'] ?? ''))) keluar(419, 'Sesi halaman habis. Muat ulang halaman kuis.');

$st = $pdo->prepare('SELECT id, kelas FROM murid WHERE id = ?'); $st->execute([(int) ($in['murid_id'] ?? 0)]); $murid = $st->fetch();
if (!$murid) keluar(422, 'Murid tidak ditemukan.');
$st = $pdo->prepare("SELECT id FROM jadwal WHERE id = ? AND jenis = 'kuis' AND (kelas = 'Semua' OR kelas = ?)");
$st->execute([(int) ($in['jadwal_id'] ?? 0), $murid['kelas']]); $jadwal = $st->fetch();
if (!$jadwal) keluar(422, 'Kuis tidak ditemukan untuk kelas ini.');

$st = $pdo->prepare('SELECT id, jawaban_benar FROM soal WHERE jadwal_id = ? ORDER BY id'); $st->execute([$jadwal['id']]); $soal = $st->fetchAll();
if (!$soal) keluar(422, 'Kuis belum memiliki soal.');

$kiriman = [];
foreach ((array) ($in['jawaban'] ?? []) as $j) {
    if (is_array($j) && isset($j['soal_id'])) $kiriman[(int) $j['soal_id']] = $j;
}
$baris = []; $benar = 0;
foreach ($soal as $s) {
    $j = $kiriman[(int) $s['id']] ?? null;
    $huruf = is_array($j) ? (string) ($j['huruf'] ?? '') : '';
    if (!in_array($huruf, ['A', 'B', 'C'], true)) keluar(422, 'Masih ada soal yang belum dijawab.');   // validasi kelengkapan
    $ok = $huruf === $s['jawaban_benar'] ? 1 : 0;
    $benar += $ok;
    $baris[] = [$s['id'], $huruf, $ok, $ok ? 1 : max(1, min(9, (int) ($j['percobaan'] ?? 1)))];
}
$nilai = (int) round($benar / count($soal) * 100);

try {
    $pdo->beginTransaction();
    $pdo->prepare('INSERT INTO hasil_kuis (murid_id, jadwal_id, nilai) VALUES (?, ?, ?)')->execute([$murid['id'], $jadwal['id'], $nilai]);
    $hid = (int) $pdo->lastInsertId();
    $ins = $pdo->prepare('INSERT INTO jawaban_kuis (hasil_id, soal_id, jawaban, benar, percobaan) VALUES (?, ?, ?, ?, ?)');
    foreach ($baris as $b) $ins->execute([$hid, $b[0], $b[1], $b[2], $b[3]]);
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    keluar(500, 'Nilai belum tersimpan. Beri tahu gurumu ya.');
}
keluar(200, 'Tersimpan.', ['nilai' => $nilai, 'benar' => $benar, 'total' => count($soal)]);
