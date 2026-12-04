<?php /** Nota penjualan. Variabel: $sale (hasil PenjualanRepo::find) */ ?>
<div class="nota">
  <b>TB ALYA</b><br>
  No: <?= e(nomorNota($sale['tanggal'], $sale['id'])) ?><br>
  Tgl: <?= e($sale['tanggal']) ?> | Kasir: <?= e($sale['kasir']) ?><br>
  --------------------------<br>
  <?php foreach ($sale['items'] as $i): ?>
    <?= e($i['nama']) ?><br>
    &nbsp;&nbsp;<?= (int) $i['jml'] ?> x <?= rp($i['harga_jual']) ?> = <?= rp($i['subtotal']) ?><br>
  <?php endforeach ?>
  --------------------------<br>
  <b>TOTAL <?= rp($sale['total']) ?></b> (<?= e($sale['metode']) ?>)<br>
  <button type="button" class="btn btn--primary btn--block noprint mt-14" data-print>Cetak nota</button>
</div>
