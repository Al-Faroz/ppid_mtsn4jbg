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
    $startValue = (string) ($item['tanggal'] ?? '');
    $start = DateTimeImmutable::createFromFormat('!Y-m-d', $startValue);
    if (!$start || $start->format('Y-m-d') !== $startValue) continue;

    $endValue = (string) ($item['tanggal_selesai'] ?? '');
    $end = $endValue !== '' ? DateTimeImmutable::createFromFormat('!Y-m-d', $endValue) : $start;
    if (!$end || $end->format('Y-m-d') !== $endValue || $end < $start) $end = $start;

    // Register the event in every month it overlaps. The day cells below
    // decide whether the event is active on that exact date.
    $month = $start->modify('first day of this month');
    $lastMonth = $end->modify('first day of this month');
    while ($month <= $lastMonth) {
        $monthKey = $month->format('Y-m');
        $months[$monthKey]['date'] = $month;
        $months[$monthKey]['events'][] = [
            'item' => $item,
            'start' => $start->format('Y-m-d'),
            'end' => $end->format('Y-m-d'),
        ];
        $month = $month->modify('+1 month');
    }
}
?>
<section class="page-block object-card calendar-object calendar-mode-<?= esc($mode, 'attr') ?>">
    <h2><?= esc($object['nama']) ?></h2>
    <?php if (!$items): ?><p class="muted">Belum ada agenda yang dipublikasikan.</p><?php else: ?>
        <?php if ($mode === 'bulan'): ?>
            <div class="calendar-month-view">
                <?php foreach ($months as $month): ?>
                    <?php $first = $month['date']; $daysInMonth = (int) $first->format('t'); $offset = (int) $first->format('N') - 1; ?>
                    <div class="mb-4">
                        <h3><?= esc($monthNames[(int) $first->format('n')] . ' ' . $first->format('Y')) ?></h3>
                        <div class="calendar-grid" role="table" aria-label="<?= esc($monthNames[(int) $first->format('n')] . ' ' . $first->format('Y'), 'attr') ?>">
                            <?php foreach (['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $weekday): ?><div class="calendar-weekday" role="columnheader"><?= esc($weekday) ?></div><?php endforeach ?>
                            <?php for ($blank = 0; $blank < $offset; $blank++): ?><div aria-hidden="true"></div><?php endfor ?>
                            <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
                                <?php $cellDate = $first->setDate((int) $first->format('Y'), (int) $first->format('n'), $day)->format('Y-m-d'); ?>
                                <div class="calendar-cell" role="cell"><strong><?= $day ?></strong>
                                    <?php foreach (($month['events'] ?? []) as $calendarEvent): ?>
                                        <?php if ($cellDate >= $calendarEvent['start'] && $cellDate <= $calendarEvent['end']): ?>
                                            <?php $event = $calendarEvent['item']; ?>
                                            <span class="calendar-event"><?= esc($event['judul']) ?><?php if (!empty($event['waktu_mulai']) && $cellDate === $calendarEvent['start']): ?> · <?= esc(substr($event['waktu_mulai'], 0, 5)) ?><?php endif ?></span>
                                        <?php endif ?>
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
                    <?php if (!empty($item['ringkasan'])): ?><p class="agenda-summary"><?= esc($item['ringkasan']) ?></p><?php endif ?>
                    <?php if (!empty($item['isi'])): ?><p><?= esc(strip_tags($item['isi'])) ?></p><?php endif ?>
                    <?php
                    $eventUrl = trim((string) ($item['tautan'] ?? ''));
                    $eventParts = $eventUrl !== '' ? parse_url($eventUrl) : false;
                    $eventIsInternal = $eventUrl !== '' && str_starts_with($eventUrl, '/') && ! str_starts_with($eventUrl, '//') && ! preg_match('/[\\x00-\\x20\\\\]/', $eventUrl);
                    $eventIsHttps = filter_var($eventUrl, FILTER_VALIDATE_URL) !== false && is_array($eventParts)
                        && strtolower((string) ($eventParts['scheme'] ?? '')) === 'https'
                        && ! isset($eventParts['user']) && ! isset($eventParts['pass']);
                    ?>
                    <?php if ($eventIsInternal || $eventIsHttps): ?><a class="calendar-event-link" href="<?= esc($eventUrl, 'attr') ?>"<?= $eventIsHttps ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>Informasi kegiatan</a><?php endif ?>
                </div>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
