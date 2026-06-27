<?php
// Загрузка JSON-данных из папки data/
function loadData(string $file): array {
    $path = __DIR__ . '/../data/' . $file . '.json';
    if (!file_exists($path)) return [];
    $content = file_get_contents($path);
    return json_decode($content, true) ?? [];
}

// Сохранение JSON-данных
function saveData(string $file, array $data): bool {
    $path = __DIR__ . '/../data/' . $file . '.json';
    return file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

// Безопасный вывод строки (XSS-защита)
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
