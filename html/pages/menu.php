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

        if (str_starts_with($line, '***')) {
            // Примечание к категории (проверяем раньше, чем '**' и '*',
            // иначе строки вида "*** ... – 20 czk" ошибочно распознаются как товар)
            if ($current !== null) {
                $categories[$current]['note'] = trim(ltrim($line, '* '));
            }
        } elseif (str_starts_with($line, '**')) {
            // Описание (состав) предыдущей позиции
            if ($current !== null && !empty($categories[$current]['items'])) {
                $last = array_key_last($categories[$current]['items']);
                $categories[$current]['items'][$last]['note'] = trim(ltrim($line, '* '));
            }
        } elseif (str_starts_with($line, '*')) {
            // Позиция меню
            if ($current !== null) {
                $text = trim(ltrim($line, '* '));
                // Разбиваем на название и цену
                if (preg_match('/^(.+?)\s*–\s*(.+)$/', $text, $m)) {
                    $categories[$current]['items'][] = [
                        'name'  => trim($m[1]),
                        'price' => trim($m[2]),
                        'note'  => null,
                    ];
                } else {
                    $categories[$current]['items'][] = [
                        'name'  => $text,
                        'price' => '',
                        'note'  => null,
                    ];
                }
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

// Бокал вина: в Bootstrap Icons такой иконки нет, поэтому свой SVG
$wineGlass = '<svg width=".9em" height=".9em" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-.125em" aria-hidden="true"><path d="M4 1.5h8l.4 3.5a4.4 4.4 0 0 1-8.8 0L4 1.5zM3.8 5h8.4M8 9.5v5M5 14.5h6"/></svg>';

// Иконки для категорий (ключ — полное название категории из .txt)
$icons = [
    // ru
    'Кофе'                => 'bi-cup-hot',
    'Другие напитки'      => 'bi-cup-straw',
    'Алкогольные напитки' => $wineGlass,
    'Завтраки и еда'      => 'bi-egg-fried',
    'Добавки к завтраку'  => 'bi-plus-circle',
    'Соленые блины'       => 'bi-circle',
    'Сладкие блины'       => 'bi-heart',
    'Дополнительно'       => 'bi-plus-circle',
    'Домашние десерты'    => 'bi-star',
    // cs
    'Káva'                => 'bi-cup-hot',
    'Další nápoje'        => 'bi-cup-straw',
    'Alkoholické nápoje'  => $wineGlass,
    'Snídaně & Jídlo'     => 'bi-egg-fried',
    'Doplňky ke snídani'  => 'bi-plus-circle',
    'Slané palačinky'     => 'bi-circle',
    'Sladké palačinky'    => 'bi-heart',
    'Extra přílohy'       => 'bi-plus-circle',
    'Domácí dezerty'      => 'bi-star',
    // en
    'Coffee'              => 'bi-cup-hot',
    'Other drinks'        => 'bi-cup-straw',
    'Alcoholic drinks'    => $wineGlass,
    'Breakfast & Food'    => 'bi-egg-fried',
    'Breakfast extras'    => 'bi-plus-circle',
    'Savoury pancakes'    => 'bi-circle',
    'Sweet pancakes'      => 'bi-heart',
    'Extras'              => 'bi-plus-circle',
    'Homemade desserts'   => 'bi-star',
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
        <?php $icon = $icons[$category] ?? 'bi-dot'; ?>
        <?php if (str_starts_with($icon, '<svg')): ?>
          <i class="bi"><?= $icon ?></i>
        <?php else: ?>
          <i class="bi <?= $icon ?>"></i>
        <?php endif; ?>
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
        <?php if ($item['note']): ?>
        <p class="menu-item-desc" style="margin:0 0 .6rem; font-size:.85em; opacity:.7;"><?= e($item['note']) ?></p>
        <?php endif; ?>
        <?php endforeach; ?>
      </div>

      <?php if ($data['note']): ?>
      <p class="menu-category-note">*** <?= e($data['note']) ?></p>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>

  </div>
</section>
