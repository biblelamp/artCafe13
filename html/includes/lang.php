<?php
// Доступные языки
define('AVAILABLE_LANGS', ['ru', 'cs', 'en']);
define('DEFAULT_LANG', 'ru');

session_start();

// Установка языка
if (isset($_GET['lang']) && in_array($_GET['lang'], AVAILABLE_LANGS)) {
    $_SESSION['lang'] = $_GET['lang'];
}

// Определяем текущий язык
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = DEFAULT_LANG;
}

$currentLang = $_SESSION['lang'];

// Загрузка переводов
$t = require __DIR__ . '/../lang/' . $currentLang . '.php';

// Хелпер — выводит строку перевода
function t(string $key): string {
    global $t;
    return isset($t[$key]) ? $t[$key] : $key;
}

// Хелпер — текущая страница для подсветки активного пункта меню
function isActive(string $page): string {
    $current = $_GET['page'] ?? 'home';
    return $current === $page ? 'active' : '';
}

// Хелпер — URL с нужным языком и страницей
function langUrl(string $lang, string $page = ''): string {
    $p = $page ? '&page=' . $page : '';
    return '?lang=' . $lang . $p;
}

// Хелпер — URL страницы (без смены языка)
function pageUrl(string $page): string {
    global $currentLang;
    return '?page=' . $page;
}
