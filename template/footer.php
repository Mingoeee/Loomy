<?php /* templates/footer.php - bagian bawah HTML (penutup header.php) */ ?>
<?php if (($role ?? '') === 'murid'): ?>
</main>
<footer class="footer">&copy; <?= date('Y') ?> Loomy &middot; Media Belajar Huruf, Angka &amp; Warna untuk TK</footer>
<?php else: ?>
    </section>
    <footer class="footer">&copy; <?= date('Y') ?> Loomy &middot; Media Belajar Huruf, Angka &amp; Warna untuk TK</footer>
  </div>
</div>
<?php endif; ?>
<script src="<?= e(aset('js/main.js')) ?>"></script>
<script src="<?= e(aset('js/' . ($role ?? 'publik') . '.js')) ?>"></script>
</body>
</html>
