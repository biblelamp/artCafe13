<?php // pages/menu.php

// Загружаем нужный языковой файл меню
$menuFile = __DIR__ . '/../data/menu_' . $currentLang . '.txt';
if (!file_exists($menuFile)) {
    $menuFile = __DIR__ . '/../data/menu_cs.txt'; // fallback
}

// Парсим файл
function parseMenu(string $file): array {
    $lines      = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $categories = [];
    $current    = null;

    foreach ($lines as $line) {
        $line = trim($line);
        if (str_starts_with($line, '*')) {
            // Позиция меню
            if ($current !== null) {
                $text = trim(ltrim($line, '* '));
                // Разбиваем на название и цену
                if (preg_match('/^(.+?)\s*–\s*(.+)$/', $text, $m)) {
                    $categories[$current]['items'][] = [
                        'name'  => trim($m[1]),
                        'price' => trim($m[2]),
                        'note'  => false,
                    ];
                } else {
                    // Строка без цены (примечание — начинается с ***)
                    $last = count($categories[$current]['items']) - 1;
                    if ($last >= 0 && str_starts_with($line, '***')) {
                        $categories[$current]['note'] = trim(ltrim($line, '* '));
                    } else {
                        $categories[$current]['items'][] = [
                            'name'  => $text,
                            'price' => '',
                            'note'  => false,
                        ];
                    }
                }
            }
        } elseif (str_starts_with($line, '***')) {
            // Примечание к категории
            if ($current !== null) {
                $categories[$current]['note'] = trim(ltrim($line, '* '));
            }
        } elseif (!empty($line)) {
            // Новая категория
            $current = $line;
            $categories[$current] = ['items' => [], 'note' => null];
        }
    }
    return $categories;
}

$menu = parseMenu($menuFile);

// Иконки для категорий
$icons = [
    // ru
    'Кофе'     => 'bi-cup-hot',
    'Чай (чашка/чайник)' => 'bi-cup-hot-fill',
    'Завтраки' => 'bi-egg-fried',
    'Блины'    => 'bi-circle',
    'Десерты'  => 'bi-star',
    // cs
    'Káva'       => 'bi-cup-hot',
    'Čaj (šálek/konvička)' => ' bi-cup-hot-fill',
    'Snídaně'    => 'bi-egg-fried',
    'Palačinky'  => 'bi-circle',
    'Dezerty'    => 'bi-star',
    // en
    'Coffee'    => 'bi-cup-hot',
    'Tea (cup/teapot)' => 'bi-cup-hot-fill',
    'Breakfast' => 'bi-egg-fried',
    'Pancakes'  => 'bi-circle',
    'Desserts'  => 'bi-star',
];
?>

<section class="cafe-section menu-page-section">
  <div style="max-width: 860px; margin: 0 auto;">
    <span class="section-eyebrow" style="display:block; text-align:center;"><?= t('nav_menu') ?></span>
    <h1 class="section-title" style="text-align:center;"><?= t('menu_title') ?></h1>
    <div class="ornament" style="justify-content:center;">✦ · ✦</div>

    <?php foreach ($menu as $category => $data): ?>
    <div class="menu-category">
      <h2 class="menu-category-title">
        <i class="bi <?= $icons[$category] ?? 'bi-dot' ?>"></i>
        <?= e($category) ?>
      </h2>

      <div class="menu-items">
        <?php foreach ($data['items'] as $item): ?>
        <div class="menu-item">
          <span class="menu-item-name"><?= e($item['name']) ?></span>
          <?php if ($item['price']): ?>
          <span class="menu-item-dots"></span>
          <span class="menu-item-price"><?= e($item['price']) ?></span>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>

      <?php if ($data['note']): ?>
      <p class="menu-category-note"><?= e($data['note']) ?></p>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>

  </div>
</section>
