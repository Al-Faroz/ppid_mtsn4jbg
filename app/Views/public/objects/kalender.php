<?php
$formatDate = static function (?string $value): string {
    if (!$value) return '';
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date ? $date->format('d M Y') : '';
};
$mode = ($object['config']['mode'] ?? 'agenda') === 'bulan' ? 'bulan' : 'agenda';
$monthNames = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$months = [];
foreach ($items as $item) {
    $dateValue = (string) ($item['tanggal'] ?? '');
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $dateValue);
    if (!$date || $date->format('Y-m-d') !== $dateValue) continue;
    $monthKey = $date->format('Y-m');
    $months[$monthKey]['date'] = $date->modify('first day of this month');
    $months[$monthKey]['days'][$date->format('j')][] = $item;
}
?>
<section class="page-block object-card calendar-object calendar-mode-<?= esc($mode, 'attr') ?>">
    <h2><?= esc($object['nama']) ?></h2>
    <?php if (!$items): ?><p class="muted">Belum ada agenda yang dipublikasikan.</p><?php else: ?>
        <?php if ($mode === 'bulan'): ?>
            <style>
                .calendar-grid{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:.35rem}
                .calendar-cell{min-height:5rem;padding:.4rem;border:1px solid #e2e8e5;border-radius:.35rem;min-width:0}
                .calendar-weekday{font-weight:600;text-align:center;padding:.35rem;font-size:.85rem}
                .calendar-event{display:block;margin-top:.25rem;font-size:.78rem;overflow-wrap:anywhere}
                .calendar-agenda-fallback{display:none}
                @media(max-width:640px){.calendar-month-view{display:none}.calendar-agenda-fallback{display:block}}
            </style>
            <div class="calendar-month-view">
                <?php foreach ($months as $month): ?>
                    <?php $first = $month['date']; $daysInMonth = (int) $first->format('t'); $offset = (int) $first->format('N') - 1; ?>
                    <div class="mb-4">
                        <h3><?= esc($monthNames[(int) $first->format('n')] . ' ' . $first->format('Y')) ?></h3>
                        <div class="calendar-grid" role="table" aria-label="<?= esc($monthNames[(int) $first->format('n')] . ' ' . $first->format('Y'), 'attr') ?>">
                            <?php foreach (['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $weekday): ?><div class="calendar-weekday" role="columnheader"><?= esc($weekday) ?></div><?php endforeach ?>
                            <?php for ($blank = 0; $blank < $offset; $blank++): ?><div aria-hidden="true"></div><?php endfor ?>
                            <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
                                <div class="calendar-cell" role="cell"><strong><?= $day ?></strong>
                                    <?php foreach (($month['days'][$day] ?? []) as $event): ?>
                                        <span class="calendar-event"><?= esc($event['judul']) ?><?php if (!empty($event['waktu_mulai'])): ?> · <?= esc(substr($event['waktu_mulai'], 0, 5)) ?><?php endif ?></span>
                                    <?php endforeach ?>
                                </div>
                            <?php endfor ?>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        <?php endif ?>
        <div class="<?= $mode === 'bulan' ? 'calendar-agenda-fallback' : '' ?>">
            <?php foreach ($items as $item): ?>
                <?php $startDate = $formatDate($item['tanggal'] ?? null); $endDate = $formatDate($item['tanggal_selesai'] ?? null); ?>
                <div class="agenda-item">
                    <div class="agenda-date"><?= esc($startDate) ?><?php if ($endDate !== '' && $endDate !== $startDate): ?> – <?= esc($endDate) ?><?php endif ?><?php if (!empty($item['waktu_mulai'])): ?> · <?= esc(substr($item['waktu_mulai'], 0, 5)) ?><?php if (!empty($item['waktu_selesai'])): ?>–<?= esc(substr($item['waktu_selesai'], 0, 5)) ?><?php endif ?><?php endif ?></div>
                    <strong><?= esc($item['judul']) ?></strong>
                    <?php if (!empty($item['lokasi'])): ?><div class="muted"><?= esc($item['lokasi']) ?></div><?php endif ?>
                    <?php if (!empty($item['isi'])): ?><p><?= esc(strip_tags($item['isi'])) ?></p><?php endif ?>
                </div>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
