<?php // pages/home.php — Главная страница ?>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg-number">13</div>

  <img src="<?= basePath() ?>/assets/img/logo.jpg" alt="Арт Кафе 13" class="hero-logo">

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
      <img src="<?= basePath() ?>/assets/img/about.jpg" alt="<?= t('about_img_alt') ?>">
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

    <div class="map-wrapper">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2560.4232781676697!2d14.432680675812152!3d50.07836151408615!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x470b948e3b7b80b7%3A0x7f77fdd02d93ad70!2sVinohradsk%C3%A1%20208%2F14%2C%20120%2000%20Vinohrady%2C%20Czechia!5e0!3m2!1sen!2sus!4v1782571729750!5m2!1sen!2sus"
        width="100%"
        height="100%"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>
</section>
