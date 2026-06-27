<?php // pages/home.php — Главная страница ?>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg-number">13</div>

  <img src="assets/img/logo.jpg" alt="Арт Кафе 13" class="hero-logo">

  <p class="hero-eyebrow">
    <i class="bi bi-palette"></i>&nbsp;&nbsp;<?= t('hero_city') ?>
  </p>

  <h1 class="hero-title">
    <?= t('hero_title') ?><br>
    <em><?= t('hero_subtitle') ?></em>
  </h1>

  <div class="hero-taglines">
    <p class="main"><?= t('hero_tagline') ?></p>
  </div>

  <div class="ornament">✦ &nbsp;·&nbsp; ✦</div>

  <div class="hero-btns">
    <a href="#menu-preview" class="btn-cafe-primary"><?= t('hero_btn_menu') ?></a>
    <a href="#contacts" class="btn-cafe-outline"><?= t('hero_btn_find') ?></a>
  </div>
</section>

<!-- О НАС -->
<section class="cafe-section about-section">
  <div class="about-grid">
    <div class="about-text">
      <span class="section-eyebrow"><?= t('about_sub') ?></span>
      <h2 class="section-title"><?= t('about_title') ?></h2>
      <div class="ornament" style="justify-content:flex-start;">✦ · ✦</div>
      <p><?= t('about_p1') ?></p>
      <p><?= t('about_p2') ?></p>
      <a href="<?= pageUrl('about') ?>" class="btn-cafe-outline"
         style="margin-top:1rem; font-size:0.8rem; padding:0.6rem 1.5rem;">
        <?= t('about_btn') ?>
      </a>
    </div>
    <div class="about-image">
      <i class="bi bi-image"></i>
      <span><?= t('about_img_alt') ?></span>
    </div>
  </div>
</section>

<!-- МЕНЮ-ПРЕВЬЮ -->
<section id="menu-preview" class="cafe-section menu-preview">
  <span class="section-eyebrow" style="display:block; text-align:center;"><?= t('menu_sub') ?></span>
  <h2 class="section-title" style="text-align:center;"><?= t('menu_title') ?></h2>

  <div class="menu-grid">
    <a href="<?= pageUrl('menu') ?>#coffee" class="menu-card">
      <i class="bi bi-cup-hot"></i>
      <h3><?= t('menu_cat1') ?></h3>
      <p><?= t('menu_cat1_desc') ?></p>
    </a>
    <a href="<?= pageUrl('menu') ?>#food" class="menu-card">
      <i class="bi bi-egg-fried"></i>
      <h3><?= t('menu_cat2') ?></h3>
      <p><?= t('menu_cat2_desc') ?></p>
    </a>
    <a href="<?= pageUrl('menu') ?>#drinks" class="menu-card">
      <i class="bi bi-glass-cocktail"></i>
      <h3><?= t('menu_cat3') ?></h3>
      <p><?= t('menu_cat3_desc') ?></p>
    </a>
  </div>

  <div style="text-align:center; margin-top:2.5rem;">
    <a href="<?= pageUrl('menu') ?>" class="btn-cafe-primary"><?= t('menu_btn') ?></a>
  </div>
</section>

<!-- КОНТАКТЫ -->
<section id="contacts" class="cafe-section contacts-section">
  <div style="text-align:center; max-width:900px; margin:0 auto;">
    <span class="section-eyebrow"><?= t('contacts_sub') ?></span>
    <h2 class="section-title"><?= t('contacts_title') ?></h2>
  </div>

  <div class="contacts-grid">
    <div>
      <div class="contact-item">
        <i class="bi bi-geo-alt"></i>
        <div>
          <div class="ci-label"><?= t('contacts_address') ?></div>
          <div class="ci-value">Vinohradská 208/14, Praha</div>
        </div>
      </div>
      <div class="contact-item">
        <i class="bi bi-clock"></i>
        <div>
          <div class="ci-label"><?= t('contacts_hours') ?></div>
          <div class="ci-value"><?= t('contacts_hours_val') ?></div>
        </div>
      </div>
      <div class="contact-item">
        <i class="bi bi-telephone"></i>
        <div>
          <div class="ci-label"><?= t('contacts_phone') ?></div>
          <div class="ci-value">+420 730 830 241</div>
        </div>
      </div>
      <div class="contact-item">
        <i class="bi bi-envelope"></i>
        <div>
          <div class="ci-label"><?= t('contacts_email') ?></div>
          <div class="ci-value">polshinaliydmila@gmail.com</div>
        </div>
      </div>
    </div>

    <div class="map-placeholder">
      <i class="bi bi-map"></i>
      <span><?= t('contacts_map') ?></span>
    </div>
  </div>
</section>
