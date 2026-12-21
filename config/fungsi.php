<?php
/* config/fungsi.php - fungsi bantu: URL, keamanan, auth, tanggal, upload, materi */

/* ---------- URL ---------- */
$_root = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
$_doc  = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
define('BASE_URL', ($_doc !== '' && strpos($_root, $_doc) === 0) ? substr($_root, strlen($_doc)) : '');

function e($s) { return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url($p = '') { return BASE_URL . '/' . ltrim($p, '/'); }
function aset($p) { return url('assets/' . $p); }
function redirect($p) { header('Location: ' . url($p)); exit; }

/* ---------- flash & CSRF ---------- */
function flash_set($tipe, $pesan) { $_SESSION['flash'] = [$tipe, $pesan]; }
function flash_get() { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_cek() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Sesi formulir tidak valid. Silakan muat ulang halaman.');
    }
}
function is_post() { return $_SERVER['REQUEST_METHOD'] === 'POST'; }

/* ---------- autentikasi guru & operator ---------- */
function user_login() {
    static $cache = false;
    global $pdo;
    if ($cache !== false) return $cache;
    $cache = null;
    if (empty($_SESSION['user_id'])) return null;
    if (time() - ($_SESSION['last'] ?? 0) > SESSION_MENIT * 60) {      // timeout 30 menit
        unset($_SESSION['user_id'], $_SESSION['role'], $_SESSION['last']);
        $_SESSION['timeout'] = true;
        return null;
    }
    $st = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $st->execute([$_SESSION['user_id']]);
    $cache = $st->fetch() ?: null;
    if ($cache) $_SESSION['last'] = time();
    return $cache;
}
function wajib_role($role) {                                            // RBAC
    $u = user_login();
    if (!$u || $u['role'] !== $role) redirect('auth/login.php');
    return $u;
}
function home_role($role) { return $role === 'operator' ? 'operator/operator_dashboard.php' : 'guru/guru_dashboard.php'; }

/* ---------- murid (tanpa login: pilih nama) ---------- */
function murid_aktif() {
    global $pdo;
    if (empty($_SESSION['murid_id'])) return null;
    $st = $pdo->prepare('SELECT * FROM murid WHERE id = ?');
    $st->execute([$_SESSION['murid_id']]);
    return $st->fetch() ?: null;
}
function wajib_murid() {
    $m = murid_aktif();
    if (!$m) { unset($_SESSION['murid_id']); redirect('murid/murid_home.php'); }
    return $m;
}

/* ---------- tanggal ---------- */
const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const HARI  = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
function tgl_indo($d) { $t = strtotime($d); return HARI[(int) date('w', $t)] . ', ' . date('j', $t) . ' ' . BULAN[(int) date('n', $t) - 1] . ' ' . date('Y', $t); }
function hari_singkat($d) { return HARI[(int) date('w', strtotime($d))]; }
function jam($t) { return str_replace(':', '.', substr($t, 0, 5)); }
function tgl_valid($d) { $x = DateTime::createFromFormat('Y-m-d', $d); return $x && $x->format('Y-m-d') === $d; }
function jam_valid($t) { return (bool) preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $t); }

/* ---------- tampilan kecil ---------- */
function badge_jenis($j) { return '<span class="badge ' . ($j === 'belajar' ? 'ok' : 'bad') . '">' . ($j === 'belajar' ? 'Belajar' : 'Kuis') . '</span>'; }
function badge_koreksi($s) { return '<span class="badge ' . ($s === 'sudah' ? 'ok' : 'bad') . '">' . ($s === 'sudah' ? 'Sudah' : 'Belum') . '</span>'; }
function badge_kkm($n) { return $n >= KKM ? '<span class="badge ok">Terpenuhi</span>' : '<span class="badge bad">Status belum terpenuhi</span>'; }
function form_hapus($id, $pesan, $extra = '') {
    return '<form method="post" class="inline" data-confirm="' . e($pesan) . '">' . csrf_field() .
        '<input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="' . (int) $id . '">' . $extra .
        '<button class="btn btn-bad sm" type="submit">Hapus</button></form>';
}

/* ---------- paginasi (query string ?page=) ---------- */
function paginasi($total, $per) {
    $max = max(1, (int) ceil($total / $per));
    $p = min(max(1, (int) ($_GET['page'] ?? 1)), $max);
    return [$p, ($p - 1) * $per, $max];
}
function pager($page, $max) {
    $mk = function ($p) { $q = $_GET; $q['page'] = $p; return '?' . http_build_query($q); };
    $h = '<div class="pager">';
    $h .= $page > 1 ? '<a href="' . e($mk($page - 1)) . '">&lt;</a>' : '<span class="dis">&lt;</span>';
    for ($i = 1; $i <= $max; $i++) $h .= '<a class="' . ($i === $page ? 'on' : '') . '" href="' . e($mk($i)) . '">' . $i . '</a>';
    $h .= $page < $max ? '<a href="' . e($mk($page + 1)) . '">&gt;</a>' : '<span class="dis">&gt;</span>';
    return $h . '</div>';
}

/* ---------- upload file (gambar / audio) ---------- */
function upload_file($field, $jenis) {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return [null, null];
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) return [null, 'Upload ' . $jenis . ' gagal (kode ' . $f['error'] . ').'];
    $aturan = [
        'gambar' => ['max' => 2 * 1048576, 'mime' => ['image/jpeg' => 'jpg', 'image/png' => 'png']],
        'audio'  => ['max' => 5 * 1048576, 'mime' => ['audio/mpeg' => 'mp3', 'audio/mp3' => 'mp3']],
    ][$jenis];
    if ($f['size'] > $aturan['max']) return [null, ucfirst($jenis) . ' terlalu besar (maks ' . ($aturan['max'] / 1048576) . ' MB).'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($aturan['mime'][$mime])) return [null, 'Format ' . $jenis . ' tidak didukung (' . ($jenis === 'gambar' ? '.png / .jpg' : '.mp3') . ').'];
    $dir = dirname(__DIR__) . '/uploads/' . $jenis;
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $nama = bin2hex(random_bytes(8)) . '.' . $aturan['mime'][$mime];
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $nama)) return [null, 'Gagal menyimpan file ' . $jenis . '.'];
    return ['uploads/' . $jenis . '/' . $nama, null];
}
function hapus_file($p) {
    if ($p && strpos($p, 'uploads/') === 0 && strpos($p, '..') === false) {
        $f = dirname(__DIR__) . '/' . $p;
        if (is_file($f)) @unlink($f);
    }
}

/* ---------- materi ---------- */
const WARNA = ['merah' => '#ff0000', 'hijau' => '#00ff2a', 'biru' => '#0066ff', 'kuning' => '#ffd500', 'ungu' => '#8a2be2', 'oranye' => '#ff8800', 'jingga' => '#ff8800', 'putih' => '#ffffff', 'hitam' => '#000000', 'coklat' => '#8b4513', 'pink' => '#ff7eb6', 'abu' => '#999999'];
function tokens($k) { return preg_split('/[\s,]+/', trim((string) $k), -1, PREG_SPLIT_NO_EMPTY); }
function warna_hex($n) { return WARNA[strtolower($n)] ?? '#dddddd'; }
function preview_materi($m, $max = 4) {
    $t = tokens($m['konten']);
    if ($m['kategori'] === 'warna') {
        $h = '<div class="swatches">';
        foreach (array_slice($t, 0, 3) as $c) $h .= '<i style="background:' . e(warna_hex($c)) . '"></i>';
        $h .= '</div>';
    } else {
        $h = '<div class="glyphs">' . e(implode(' ', array_slice($t, 0, $max))) . '</div>';
    }
    return $h . (count($t) > ($m['kategori'] === 'warna' ? 3 : $max) ? '<div class="dots">•••</div>' : '');
}
function kartu_materi($m, $aksi) {
    return '<div class="mcard"><div class="mprev">' . preview_materi($m) . '</div><h3>' . e($m['judul']) . '</h3>' . $aksi . '</div>';
}


/* ---------- tambahan v2 ---------- */
function ikon_cari() {
    return '<span class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#000" stroke-width="2.2" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/></svg></span>';
}
function input_password($id, $name, $auto = 'current-password', $ph = '') {
    $mata = '<svg class="e-buka" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#333" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>'
          . '<svg class="e-tutup" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#333" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.9 10.9 0 0 1 12 19C5 19 1 12 1 12a18.5 18.5 0 0 1 5.1-5.9M9.9 4.2A10.9 10.9 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.2 3.2M1 1l22 22"/></svg>';
    return '<div class="pw"><input id="' . e($id) . '" name="' . e($name) . '" type="password" autocomplete="' . e($auto) . '" placeholder="' . e($ph) . '">'
         . '<button type="button" class="pw-eye" aria-label="Tampilkan password" aria-pressed="false" data-target="' . e($id) . '">' . $mata . '</button></div>';
}
function stat_kartu($label, $nilai, $href) {
    return '<a class="stat" href="' . e($href) . '" title="Buka ' . e($label) . '"><span>' . e($label) . '</span><b>' . (int) $nilai . '</b></a>';
}
function password_kuat($p) { return strlen($p) >= 8 && preg_match('/[A-Za-z]/', $p) && preg_match('/\d/', $p); }
const MSG_PASSWORD = 'Password minimal 8 karakter dan mengandung huruf serta angka.';
function kelas_filter($v) { return in_array($v, ['TK A', 'TK B'], true) ? $v : ''; }
function url_abs($p) {
    $host = preg_replace('/[^a-zA-Z0-9.:\-]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    return ($https ? 'https' : 'http') . '://' . $host . url($p);
}
function kirim_email($to, $subjek, $isi) {
    $h = 'From: ' . MAIL_DARI . "\r\nContent-Type: text/plain; charset=UTF-8";
    return @mail($to, $subjek, $isi, $h);
}
function telepon_valid($t) { return (bool) preg_match('/^[0-9+\- ]{0,20}$/', $t); }
function kop_hasil($n) { return $n >= KKM ? 'Terpenuhi' : 'Belum terpenuhi'; }

/* ---------- v4: rincian jawaban kuis (koreksi guru, detail laporan operator, raport) ---------- */
function rincian_hasil($hasil_id) {
    global $pdo;
    $st = $pdo->prepare('SELECT j.jawaban, j.benar, j.percobaan, s.id AS soal_id, s.pertanyaan, s.tampilan, s.pilihan_a, s.pilihan_b, s.pilihan_c, s.jawaban_benar, m.kategori
        FROM jawaban_kuis j JOIN soal s ON s.id = j.soal_id LEFT JOIN materi m ON m.id = s.materi_id WHERE j.hasil_id = ? ORDER BY j.id');
    $st->execute([(int) $hasil_id]);
    return $st->fetchAll();
}
function teks_pilihan($r, $huruf) { $k = 'pilihan_' . strtolower((string) $huruf); return array_key_exists($k, $r) ? $r[$k] : ''; }
function ringkas_rincian($rows) {
    $total = count($rows); $benar = 0; $kat = [];
    foreach ($rows as $r) {
        $k = $r['kategori'] ?: 'lainnya';
        if (!isset($kat[$k])) $kat[$k] = ['total' => 0, 'benar' => 0];
        $kat[$k]['total']++;
        if ($r['benar']) { $benar++; $kat[$k]['benar']++; }
    }
    foreach ($kat as $k => $v) $kat[$k]['persen'] = (int) round($v['benar'] / $v['total'] * 100);
    return ['total' => $total, 'benar' => $benar, 'persen' => $total ? (int) round($benar / $total * 100) : 0, 'kategori' => $kat];
}
/* kalimat analisis: kategori mana yang sudah dikuasai dan mana yang perlu dilatih (batas = KKM) */
function analisis_rincian($rg) {
    $baik = []; $lemah = [];
    foreach ($rg['kategori'] as $k => $v) {
        $t = ucfirst($k) . ' (' . $v['benar'] . '/' . $v['total'] . ')';
        if ($v['persen'] >= KKM) $baik[] = $t; else $lemah[] = $t;
    }
    $h = [];
    if ($baik) $h[] = 'Sudah baik pada: ' . implode(', ', $baik) . '.';
    if ($lemah) $h[] = 'Perlu dilatih lagi pada: ' . implode(', ', $lemah) . '.';
    return implode(' ', $h);
}
function tampilan_soal_html($t) {
    $t = (string) $t;
    if ($t === '') return '';
    if (preg_match('/^#[0-9a-fA-F]{6}$/', $t)) return '<span class="sw" style="background:' . e($t) . '" title="Warna ' . e($t) . '"></span>';
    return '<span class="tp">' . e($t) . '</span>';
}
/* tabel rincian per soal. $kelas: 'rtabel' (layar) atau 'tbl' (cetak) */
function tabel_rincian($rows, $kelas = 'rtabel') {
    if (!$rows) return '';
    $h = '<table class="' . e($kelas) . '"><thead><tr><th class="c">No</th><th>Soal</th><th>Materi</th><th>Jawaban murid</th><th>Jawaban benar</th><th>Hasil</th></tr></thead><tbody>';
    foreach ($rows as $i => $r) {
        $jm = $r['jawaban'] . '. ' . teks_pilihan($r, $r['jawaban']);
        $jb = $r['jawaban_benar'] . '. ' . teks_pilihan($r, $r['jawaban_benar']);
        $hasil = $r['benar'] ? '<span class="hb">&#10004; Benar</span>'
            : '<span class="hs">&#10008; Salah</span>' . ((int) $r['percobaan'] > 1 ? '<br><small>benar setelah ' . (int) $r['percobaan'] . ' kali coba</small>' : '');
        $h .= '<tr class="' . ($r['benar'] ? 'benar' : 'salah') . '"><td class="c">' . ($i + 1) . '</td><td>' . e($r['pertanyaan']) . ' ' . tampilan_soal_html($r['tampilan'])
            . '</td><td>' . ($r['kategori'] ? e(ucfirst($r['kategori'])) : '-') . '</td><td>' . e($jm) . '</td><td>' . e($jb) . '</td><td>' . $hasil . '</td></tr>';
    }
    return $h . '</tbody></table>';
}
function ringkasan_akurasi_html($rg) {
    if (!$rg['total']) return '';
    $h = '<div class="akurasi"><p class="ak-angka"><b>' . $rg['benar'] . '</b> dari ' . $rg['total'] . ' soal dijawab benar pada percobaan pertama <span>(akurasi ' . $rg['persen'] . '%)</span></p>'
       . '<div class="bar" role="img" aria-label="Akurasi ' . $rg['persen'] . ' persen"><i style="width:' . $rg['persen'] . '%"></i></div><ul class="ak-kat">';
    foreach ($rg['kategori'] as $k => $v)
        $h .= '<li class="' . ($v['persen'] >= KKM ? 'ok' : 'lemah') . '"><b>' . e(ucfirst($k)) . '</b> ' . $v['benar'] . '/' . $v['total'] . ' benar</li>';
    return $h . '</ul><p class="ak-saran">' . e(analisis_rincian($rg)) . '</p></div>';
}

function ringkas_teks($t, $n = 60) {
    $t = trim(preg_replace('/\s+/', ' ', (string) $t));
    if ($t === '') return '-';
    if (function_exists('mb_strimwidth')) return mb_strimwidth($t, 0, $n, '…', 'UTF-8');
    return strlen($t) > $n ? substr($t, 0, $n - 3) . '...' : $t;
}