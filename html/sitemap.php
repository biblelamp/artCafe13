<?php
// sitemap.php — динамический sitemap для поисковиков
// Доступен по адресу: artcafe13.cz/sitemap.xml (через .htaccess)

header('Content-Type: application/xml; charset=UTF-8');

$domain   = 'https://artcafe13.cz';
$pages    = ['', 'menu', 'gallery', 'about', 'contacts'];
$langs    = ['cs' => '', 'ru' => 'ru', 'en' => 'en'];
$today    = date('Y-m-d');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">

<?php foreach ($pages as $page):
  // Собираем все языковые варианты этой страницы
  $urls = [];
  foreach ($langs as $lang => $prefix) {
    if ($prefix === '') {
      // Чешский — без префикса
      $urls[$lang] = $domain . ($page ? '/' . $page : '/');
    } else {
      $urls[$lang] = $domain . '/' . $prefix . ($page ? '/' . $page : '');
    }
  }

  // Приоритет: главная = 1.0, остальные = 0.8
  $priority   = $page === '' ? '1.0' : '0.8';
  $changefreq = $page === '' ? 'weekly' : 'monthly';
?>
<?php foreach ($urls as $lang => $url): ?>
  <url>
    <loc><?= htmlspecialchars($url) ?></loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq><?= $changefreq ?></changefreq>
    <priority><?= $priority ?></priority>
    <?php foreach ($urls as $hreflang => $hrefurl): ?>
    <xhtml:link rel="alternate" hreflang="<?= $hreflang ?>" href="<?= htmlspecialchars($hrefurl) ?>"/>
    <?php endforeach; ?>
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($urls['cs']) ?>"/>
  </url>
<?php endforeach; ?>

<?php endforeach; ?>
</urlset>
