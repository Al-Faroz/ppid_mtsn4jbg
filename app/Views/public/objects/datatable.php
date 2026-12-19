<?php $config = $object['config']; $columns = $config['kolom'] ?? [['field'=>'judul','label'=>'Judul']]; ?>
<section class="page-block object-card"><h2><?= esc($config['judul_tabel'] ?? $object['nama']) ?></h2>
<?php if (!empty($config['pengantar'])): ?><p><?= esc($config['pengantar']) ?></p><?php endif ?>
<?php if (!$items): ?><p class="muted">Belum ada data yang dipublikasikan.</p><?php else: ?>
<div class="responsive-table"><table><thead><tr><?php foreach ($columns as $column): ?><th><?= esc($column['label'] ?? '') ?></th><?php endforeach ?></tr></thead><tbody>
<?php foreach ($items as $item): ?><tr><?php foreach ($columns as $column): $field = $column['field'] ?? 'judul'; ?><td><?php if ($field === 'file_id' && !empty($item['file_id'])): ?>Dokumen tersedia<?php elseif ($field === 'isi'): ?><?= esc(strip_tags((string)($item[$field] ?? ''))) ?><?php else: ?><?= esc((string)($item[$field] ?? '')) ?><?php endif ?></td><?php endforeach ?></tr><?php endforeach ?>
</tbody></table></div><?php endif ?></section>