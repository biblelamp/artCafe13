<?php // pages/gallery.php

// Сканируем папку с фото
$galleryDir  = __DIR__ . '/../assets/img/gallery/';
$galleryPath = basePath() . '/assets/img/gallery/';
$allowed     = ['jpg', 'jpeg', 'png', 'webp'];

$photos = [];
if (is_dir($galleryDir)) {
    foreach (scandir($galleryDir) as $file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $photos[] = $file;
        }
    }
}

// Случайный порядок
shuffle($photos);
?>

<section class="cafe-section gallery-section">
  <div style="max-width: 1200px; margin: 0 auto;">
    <span class="section-eyebrow" style="display:block; text-align:center;"><?= t('gallery_sub') ?></span>
    <h1 class="section-title" style="text-align:center;"><?= t('gallery_title') ?></h1>
    <div class="ornament" style="justify-content:center;">✦ · ✦</div>

    <?php if (empty($photos)): ?>
      <p style="text-align:center; opacity:0.5; margin-top:3rem;"><?= t('gallery_empty') ?></p>
    <?php else: ?>
      <div class="gallery-grid">
        <?php foreach ($photos as $photo): ?>
          <div class="gallery-item" onclick="openLightbox('<?= $galleryPath . e($photo) ?>')">
            <img src="<?= $galleryPath . e($photo) ?>" alt="<?= t('gallery_photo_alt') ?>" loading="lazy">
            <div class="gallery-overlay"><i class="bi bi-zoom-in"></i></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- LIGHTBOX -->
<div class="lightbox" id="lightbox" onclick="closeLightbox()">
  <button class="lightbox-close" onclick="closeLightbox()"><i class="bi bi-x-lg"></i></button>
  <button class="lightbox-prev" onclick="prevPhoto(event)"><i class="bi bi-chevron-left"></i></button>
  <button class="lightbox-next" onclick="nextPhoto(event)"><i class="bi bi-chevron-right"></i></button>
  <div class="lightbox-inner" onclick="event.stopPropagation()">
    <img id="lightbox-img" src="" alt="">
  </div>
</div>

<script>
const photos = <?= json_encode(array_map(fn($p) => $galleryPath . $p, $photos)) ?>;
let currentIndex = 0;

function openLightbox(src) {
  currentIndex = photos.indexOf(src);
  document.getElementById('lightbox-img').src = src;
  document.getElementById('lightbox').classList.add('active');
  document.body.style.overflow = 'hidden';
}

function closeLightbox() {
  document.getElementById('lightbox').classList.remove('active');
  document.body.style.overflow = '';
}

function prevPhoto(e) {
  e.stopPropagation();
  currentIndex = (currentIndex - 1 + photos.length) % photos.length;
  document.getElementById('lightbox-img').src = photos[currentIndex];
}

function nextPhoto(e) {
  e.stopPropagation();
  currentIndex = (currentIndex + 1) % photos.length;
  document.getElementById('lightbox-img').src = photos[currentIndex];
}

document.addEventListener('keydown', function(e) {
  const lb = document.getElementById('lightbox');
  if (!lb.classList.contains('active')) return;
  if (e.key === 'Escape')     closeLightbox();
  if (e.key === 'ArrowLeft')  prevPhoto(e);
  if (e.key === 'ArrowRight') nextPhoto(e);
});
</script>
