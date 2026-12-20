<?php
$address = trim((string) ($address ?? ''));
$email = trim((string) ($email ?? ''));
$phone = trim((string) ($phone ?? ''));
$phoneHref = preg_replace('/[^0-9+]/', '', $phone);
if ($address !== '' || $email !== '' || $phone !== ''):
?>
<section class="landing-contact" aria-labelledby="landing-contact-title">
    <div class="landing-contact-copy">
        <p class="landing-contact-eyebrow">Informasi Kontak</p>
        <h2 id="landing-contact-title">Hubungi MTsN 4 Jombang</h2>
        <p>Silakan gunakan informasi resmi berikut untuk menghubungi madrasah.</p>
    </div>
    <div class="landing-contact-details">
        <?php if ($address !== ''): ?>
            <div class="landing-contact-item"><strong>Alamat</strong><span><?= esc($address) ?></span></div>
        <?php endif ?>
        <?php if ($phone !== ''): ?>
            <div class="landing-contact-item"><strong>Telepon</strong><a href="tel:<?= esc($phoneHref, 'attr') ?>"><?= esc($phone) ?></a></div>
        <?php endif ?>
        <?php if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)): ?>
            <div class="landing-contact-item"><strong>Email</strong><a href="mailto:<?= esc($email, 'attr') ?>"><?= esc($email) ?></a></div>
        <?php endif ?>
    </div>
</section>
<?php endif ?>
