<?php
// =============================================
// index.php — единая точка входа
// Маршрутизация через URL (см. includes/lang.php)
// =============================================

require_once __DIR__ . '/includes/lang.php';
require_once __DIR__ . '/includes/functions.php';

// $currentPage и $currentLang установлены в lang.php
$allowedPages = AVAILABLE_PAGES;

if (!in_array($currentPage, $allowedPages)) {
    $currentPage = 'home';
}

// Заголовок вкладки
$pageTitles = [
    'home'     => 'Арт Кафе 13',
    'menu'     => t('nav_menu'),
    'gallery'  => t('nav_gallery'),
    'about'    => t('nav_about'),
    'contacts' => t('nav_contacts'),
];
$pageTitle = $pageTitles[$currentPage];

require_once __DIR__ . '/includes/header.php';
require __DIR__ . '/pages/' . $currentPage . '.php';
require_once __DIR__ . '/includes/footer.php';
