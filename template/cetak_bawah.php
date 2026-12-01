<?php /* templates/cetak_bawah.php */ ?>
<p class="tgl-cetak">Dicetak pada <?= e(tgl_indo(date('Y-m-d'))) ?>, pukul <?= date('H.i') ?> oleh <?= e($USER['nama']) ?></p>
<script src="<?= e(aset('js/cetak.js')) ?>"></script>
</body>
</html>
