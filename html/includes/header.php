<?php
// includes/header.php — подключается в начале каждой страницы
// Переменная $pageTitle должна быть задана до подключения
$pageTitle = $pageTitle ?? 'Арт Кафе 13';
?>
<!DOCTYPE html>
<html lang="<?= $currentLang ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — Арт Кафе 13</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Lora:wght@400;500&display=swap" rel="stylesheet">
  <link href="<?= basePath() ?>/assets/css/style.css" rel="stylesheet">
  <meta property="og:image" content="<?= basePath() ?>/assets/img/logo.jpg">
  <link rel="icon" href="<?= basePath() ?>/assets/img/favicon.ico" type="image/x-icon">
</head>
<body>

<nav class="cafe-nav">
  <a class="nav-logo" href="<?= pageUrl('home') ?>">
    <img src="<?= basePath() ?>/assets/img/logo.jpg" alt="Арт Кафе 13" class="nav-logo-img">
    <?= t('hero_title') ?> <span>13</span>
  </a>

  <ul class="nav-links">
    <li><a href="<?= pageUrl('menu') ?>" class="<?= isActive('menu') ?>"><?= t('nav_menu') ?></a></li>
    <li><a href="<?= pageUrl('gallery') ?>" class="<?= isActive('gallery') ?>"><?= t('nav_gallery') ?></a></li>
    <li><a href="<?= pageUrl('about') ?>" class="<?= isActive('about') ?>"><?= t('nav_about') ?></a></li>
    <li><a href="<?= pageUrl('contacts') ?>" class="<?= isActive('contacts') ?>"><?= t('nav_contacts') ?></a></li>
  </ul>

  <div class="nav-lang">
    <?php foreach (AVAILABLE_LANGS as $lang): ?>
      <a href="<?= langUrl($lang) ?>"
         class="lang-btn <?= $currentLang === $lang ? 'active' : '' ?>">
        <?= strtoupper($lang) ?>
      </a>
    <?php endforeach; ?>
  </div>
</nav>
