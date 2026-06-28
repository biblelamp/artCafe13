<?php
// =============================================
// includes/lang.php — система языков
// URL-структура:
//   /              → ru, home
//   /menu          → ru, menu
//   /en/           → en, home
//   /en/menu       → en, menu
//   /cs/contacts   → cs, contacts
// =============================================

define('AVAILABLE_LANGS', ['ru', 'cs', 'en']);
define('DEFAULT_LANG',    'cs');
define('AVAILABLE_PAGES', ['home', 'menu', 'gallery', 'about', 'contacts']);

session_start();

// ---------- Парсим URI ----------
$requestUri  = $_SERVER['REQUEST_URI'];

// Убираем query string и leading slash
$path = parse_url($requestUri, PHP_URL_PATH);
$path = trim($path, '/');

// Убираем возможный subdirectory (если сайт не в корне)
// Определяем базовый путь скрипта относительно корня
$scriptDir = trim(dirname($_SERVER['SCRIPT_NAME']), '/');
if ($scriptDir && strpos($path, $scriptDir) === 0) {
    $path = trim(substr($path, strlen($scriptDir)), '/');
}

$segments = $path ? explode('/', $path) : [];

// ---------- Определяем язык и страницу ----------
$currentLang = DEFAULT_LANG;
$currentPage = 'home';

if (count($segments) === 0) {
    // /  → ru, home
    $currentLang = DEFAULT_LANG;
    $currentPage = 'home';

} elseif (count($segments) === 1) {
    if (in_array($segments[0], AVAILABLE_LANGS)) {
        // /en  → en, home
        $currentLang = $segments[0];
        $currentPage = 'home';
    } elseif (in_array($segments[0], AVAILABLE_PAGES)) {
        // /menu  → ru, menu
        $currentLang = DEFAULT_LANG;
        $currentPage = $segments[0];
    }

} elseif (count($segments) >= 2) {
    if (in_array($segments[0], AVAILABLE_LANGS)) {
        // /en/menu  → en, menu
        $currentLang = $segments[0];
        $currentPage = in_array($segments[1], AVAILABLE_PAGES) ? $segments[1] : 'home';
    }
}

// Сохраняем язык в сессию
$_SESSION['lang'] = $currentLang;

// ---------- Загружаем переводы ----------
$t = require __DIR__ . '/../lang/' . $currentLang . '.php';

// ---------- Хелперы ----------

// Перевод строки
function t(string $key): string {
    global $t;
    return $t[$key] ?? $key;
}

// URL страницы на текущем языке
function pageUrl(string $page): string {
    global $currentLang;
    $base = basePath();
    if ($currentLang === DEFAULT_LANG) {
        return $base . ($page === 'home' ? '/' : '/' . $page);
    }
    return $base . '/' . $currentLang . ($page === 'home' ? '' : '/' . $page);
}

// URL для смены языка (остаёмся на той же странице)
function langUrl(string $lang): string {
    global $currentPage;
    $base = basePath();
    if ($lang === DEFAULT_LANG) {
        return $base . ($currentPage === 'home' ? '/' : '/' . $currentPage);
    }
    return $base . '/' . $lang . ($currentPage === 'home' ? '' : '/' . $currentPage);
}

// Базовый путь (если сайт в поддиректории)
function basePath(): string {
    $dir = trim(dirname($_SERVER['SCRIPT_NAME']), '/');
    return $dir ? '/' . $dir : '';
}

// Активный пункт меню
function isActive(string $page): string {
    global $currentPage;
    return $currentPage === $page ? 'active' : '';
}
