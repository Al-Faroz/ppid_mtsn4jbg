<?php
$data = is_array($object['data'] ?? null) ? $object['data'] : [];
$config = is_array($object['config'] ?? null) ? $object['config'] : [];
?>
<section class="page-block object-card">
    <?= view('components/objects/button_cta', ['data' => $data, 'config' => $config]) ?>
</section>