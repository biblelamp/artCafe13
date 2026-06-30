<?php
// Безопасный вывод строки (XSS-защита)
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// Получение первого слова строки
function firstWord(string $str): string {
    $pos = strpos($str, ' ');
    return $pos === false ? $str : substr($str, 0, $pos);
}
