<?php
/** Variabel: $today, $hariIni, $jumlahLow, $menipis, $terlaris, $transaksi, $pembelian, $series */
?>
<h1>Dashboard</h1>
<p class="sub">Ringkasan toko hari ini, <?= e($today) ?>.</p>

<div class="cards">
  <div class="box"><div class="muted">Pendapatan hari ini</div><div class="stat-value"><?= rp($hariIni['total']) ?></div></div>
  <div class="box"><div class="muted">Transaksi hari ini</div><div class="stat-value"><?= (int) $hariIni['jml'] ?></div></div>
  <div class="box"><div class="muted">Stok menipis &amp; habis</div><div class="stat-value"><?= (int) $jumlahLow ?> barang</div></div>
  <?php if (is_owner()): ?>
    <div class="box"><div class="muted">Laba kotor hari ini</div><div class="stat-value"><?= rp($hariIni['laba']) ?></div></div>
  <?php endif ?>
</div>

<div class="grid-chart">
  <div class="box">
    <h2>Penjualan dan pembelian, 7 hari</h2>
    <?php partial('bar_chart', ['series' => $series]) ?>
    <small class="muted"><span class="badge badge--info">Penjualan</span> <span class="badge badge--accent">Pembelian</span></small>
  </div>
  <div class="box">
    <h2>Barang terlaris</h2>
    <?php foreach ($terlaris as $t): ?>
      <div class="row between mb-8"><span><?= e($t['nama']) ?></span><b><?= (int) $t['jml'] ?> <?= e($t['satuan']) ?></b></div>
    <?php endforeach ?>
    <?php if (!$terlaris): ?><div class="empty">Belum ada penjualan.</div><?php endif ?>
  </div>
</div>

<div class="grid-tables">
  <div class="box">
    <h2>Stok menipis &amp; habis</h2>
    <div class="table-wrap"><table>
      <tr><th>Barang</th><th class="text-right">Stok</th><th class="text-right">Min.</th><th></th></tr>
      <?php foreach ($menipis as $b): $status = status_stok($b['stok'], $b['stok_min']); ?>
        <tr>
          <td><?= e($b['nama']) ?></td>
          <td class="text-right"><span class="badge <?= $status['badge'] ?>"><?= (int) $b['stok'] ?> <?= e($b['satuan']) ?></span></td>
          <td class="text-right"><?= (int) $b['stok_min'] ?></td>
          <td class="text-right"><a class="btn btn--small" href="<?= url('pembelian?restock=' . (int) $b['id']) ?>">Restock</a></td>
        </tr>
      <?php endforeach ?>
      <?php if (!$menipis): ?><tr><td colspan="4" class="empty">Semua stok aman.</td></tr><?php endif ?>
    </table></div>
  </div>
  <div class="box">
    <h2>Transaksi terbaru</h2>
    <div class="table-wrap"><table>
      <?php foreach ($transaksi as $p): ?>
        <tr>
          <td><?= e(nomorNota($p['tanggal'], $p['id'])) ?><br><small class="muted"><?= e($p['kasir']) ?>, <?= e($p['metode']) ?></small></td>
          <td class="text-right"><b><?= rp($p['total']) ?></b></td>
        </tr>
      <?php endforeach ?>
    </table></div>
  </div>
</div>

<div class="box mt-14">
  <h2>Pembelian terbaru dari supplier</h2>
  <div class="table-wrap"><table>
    <?php foreach ($pembelian as $p): ?>
      <tr>
        <td><?= e($p['supplier']) ?></td>
        <td><?= $p['no_nota'] !== '' ? e($p['no_nota']) : '<small class="muted">tanpa nomor nota</small>' ?></td>
        <td><?= e($p['tanggal']) ?></td>
        <td class="text-right"><b><?= rp($p['total']) ?></b></td>
      </tr>
    <?php endforeach ?>
  </table></div>
</div>
