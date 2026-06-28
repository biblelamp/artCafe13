<?php // pages/about.php ?>

<section class="cafe-section about-section">
  <div class="about-grid">
    <div class="about-text">
      <span class="section-eyebrow"><?= t('about_sub') ?></span>
      <h1 class="section-title"><?= t('about_title') ?></h1>
      <div class="ornament" style="justify-content:flex-start;">✦ · ✦</div>
      <p><?= t('about_p1') ?></p>
      <p><?= t('about_p2') ?></p>
    </div>
    <div class="about-image">
      <img src="<?= basePath() ?>/assets/img/about.jpg" alt="<?= t('about_img_alt') ?>">
    </div>
  </div>
</section>
