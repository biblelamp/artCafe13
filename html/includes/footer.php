<?php // includes/footer.php ?>

<footer class="cafe-footer">
  <img src="<?= basePath() ?>/assets/img/logo.jpg" alt="Арт Кафе 13" class="footer-logo-img">
  <div class="footer-logo"><?= t('hero_title') ?> <span>13</span></div>

  <div class="social-icons">
    <a href="https://instagram.com/artcafe13cz/" target="_blank" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
    <a href="https://facebook.com/artcafe13" target="_blank" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
    <a href="mailto:polshinaliydmila@gmail.com" aria-label="Email"><i class="bi bi-envelope"></i></a>
  </div>

  <div class="footer-links">
    <a href="<?= pageUrl('menu') ?>"><?= t('nav_menu') ?></a>
    <a href="<?= pageUrl('gallery') ?>"><?= t('nav_gallery') ?></a>
    <a href="<?= pageUrl('about') ?>"><?= t('nav_about') ?></a>
    <a href="<?= pageUrl('contacts') ?>"><?= t('nav_contacts') ?></a>
  </div>

  <p><?= t('footer_copy') ?></p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= basePath() ?>/assets/js/main.js"></script>
</body>
</html>
