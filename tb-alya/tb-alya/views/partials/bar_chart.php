<?php
/** Grafik batang SVG 7 hari. Variabel: $series = [['tgl'=>, 'jual'=>, 'beli'=>], ...] */
$mx = max(1, ...array_map(fn ($d) => max($d['jual'], $d['beli']), $series));
?>
<svg viewBox="0 0 420 150" width="100%" role="img" aria-label="Penjualan dan pembelian 7 hari terakhir">
<?php foreach ($series as $i => $d):
    $x  = 14 + $i * 58;
    $h1 = round($d['jual'] / $mx * 100, 1);
    $h2 = round($d['beli'] / $mx * 100, 1); ?>
  <rect x="<?= $x ?>" y="<?= 120 - $h1 ?>" width="15" height="<?= $h1 ?>" rx="2" fill="var(--pr)"/>
  <rect x="<?= $x + 16 ?>" y="<?= 120 - $h2 ?>" width="15" height="<?= $h2 ?>" rx="2" fill="var(--ac)"/>
  <text x="<?= $x + 15 ?>" y="138" text-anchor="middle" font-size="10" fill="var(--mu)"><?= e(date('d/m', strtotime($d['tgl']))) ?></text>
<?php endforeach ?>
</svg>
