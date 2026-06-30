<?php // pages/contacts.php ?>

<section class="cafe-section contacts-section">
  <div style="max-width: 900px; margin: 0 auto;">
    <span class="section-eyebrow"><?= t('contacts_sub') ?></span>
    <h1 class="section-title"><?= t('contacts_title') ?></h1>
    <div class="ornament" style="justify-content:flex-start;">✦ · ✦</div>

    <div class="contacts-info-grid">
      <div class="contact-item">
        <i class="bi bi-geo-alt"></i>
        <div>
          <div class="ci-label"><?= t('contacts_address') ?></div>
          <div class="ci-value">Vinohradská 208/14, Praha 2 – Vinohrady</div>
        </div>
      </div>
      <div class="contact-item">
        <i class="bi bi-clock"></i>
        <div>
          <div class="ci-label"><?= t('contacts_hours') ?></div>
          <div class="ci-value"><?= t('contacts_hours_val') ?></div>
        </div>
      </div>
      <div class="contact-item">
        <i class="bi bi-telephone"></i>
        <div>
          <div class="ci-label"><?= t('contacts_phone') ?></div>
          <div class="ci-value">+420 730 830 241</div>
        </div>
      </div>
      <div class="contact-item">
        <i class="bi bi-envelope"></i>
        <div>
          <div class="ci-label"><?= t('contacts_email') ?></div>
          <div class="ci-value">polshinaliydmila@gmail.com</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- КАРТА — на всю ширину -->
<div class="map-fullwidth">
  <iframe
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2560.4232781676697!2d14.432680675812152!3d50.07836151408615!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x470b948e3b7b80b7%3A0x7f77fdd02d93ad70!2sVinohradsk%C3%A1%20208%2F14%2C%20120%2000%20Vinohrady%2C%20Czechia!5e0!3m2!1sen!2sus!4v1782571729750!5m2!1sen!2sus"
    width="100%"
    height="100%"
    style="border:0;"
    allowfullscreen=""
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade">
  </iframe>
</div>
