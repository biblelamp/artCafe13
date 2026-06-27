<?php
// =============================================
// index.php — единая точка входа
// Маршрутизация: ?page=home|menu|gallery|about|contacts
// =============================================

require_once __DIR__ . '/includes/lang.php';
require_once __DIR__ . '/includes/functions.php';

$page = $_GET['page'] ?? 'home';
$allowedPages = ['home', 'menu', 'gallery', 'about', 'contacts'];

if (!in_array($page, $allowedPages)) {
    $page = 'home';
}

// Заголовок вкладки
$pageTitles = [
    'home'     => 'Арт Кафе 13',
    'menu'     => t('nav_menu'),
    'gallery'  => t('nav_gallery'),
    'about'    => t('nav_about'),
    'contacts' => t('nav_contacts'),
];
$pageTitle = $pageTitles[$page];

require_once __DIR__ . '/includes/header.php';

// Маршрутизация
if ($page === 'home') {
    require __DIR__ . '/pages/home.php';
} else {
    require __DIR__ . '/pages/' . $page . '.php';
}

require_once __DIR__ . '/includes/footer.php';
