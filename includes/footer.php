  <footer class="footer">
    <a href="index.php#top" class="nav-brand"><?= e($site['name']) ?> <span>DEV</span></a>
    <nav>
      <a href="index.php#projets">Projets</a>
      <a href="index.php#stack">Stack</a>
      <a href="<?= e($waLink) ?>" target="_blank" rel="noopener">WhatsApp</a>
      <a href="mailto:<?= e($site['email']) ?>">Email</a>
    </nav>
    <span class="mono">© <?= date('Y') ?> <?= e($site['fullname']) ?></span>
  </footer>

  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js"></script>
  <script src="assets/js/main.js?v=4"></script>
</body>
</html>
