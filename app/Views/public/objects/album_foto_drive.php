<?php $data = $object['data']; $photos = $object['album_photos'] ?? []; ?>
<section class="page-block object-card album-foto-drive">
 <h2><?= esc($data['judul'] ?? $object['nama']) ?></h2>
 <?php if (!empty($data['deskripsi'])): ?><p><?= esc($data['deskripsi']) ?></p><?php endif ?>
 <?php if ($photos): ?>
 <div class="row g-3">
 <?php foreach ($photos as $photo): ?>
  <?php $imageUrl = $photo['thumbnail_url'] ?? ''; $openUrl = $photo['web_view_url'] ?? ''; ?>
  <?php if ($imageUrl !== '' && $openUrl !== ''): ?>
  <div class="col-6 col-md-4 col-lg-3">
   <a href="<?= esc($openUrl) ?>" target="_blank" rel="noopener noreferrer" class="d-block">
    <img src="<?= esc($imageUrl) ?>" alt="<?= esc($photo['nama_file']) ?>" loading="lazy" class="img-fluid rounded w-100" style="aspect-ratio:4/3;object-fit:cover">
   </a>
   <?php if (!empty($object['config']['tampilkan_caption']) && !empty($photo['deskripsi'])): ?><p class="small mt-1 mb-0"><?= esc($photo['deskripsi']) ?></p><?php endif ?>
  </div>
  <?php endif ?>
 <?php endforeach ?>
 </div>
 <?php else: ?><p class="muted">Belum ada foto publik pada folder album ini.</p><?php endif ?>
</section>