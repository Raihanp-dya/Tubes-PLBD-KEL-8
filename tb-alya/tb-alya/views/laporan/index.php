<?php /** Variabel: $dari, $sampai, $jual, $beli, $transaksi */ ?>
<h1>Laporan</h1>
<p class="sub">Penjualan, pembelian, dan laba pada rentang tanggal.</p>

<form class="row" method="get" action="<?= url('laporan') ?>" data-autosubmit>
  <label>Dari <input type="date" name="dari" value="<?= e($dari) ?>"></label>
  <label>Sampai <input type="date" name="sampai" value="<?= e($sampai) ?>"></label>
  <noscript><button type="submit">Tampilkan</button></noscript>
</form>

<div class="cards">
  <div class="box"><div class="muted">Total penjualan</div><div class="stat-value"><?= rp($jual['total']) ?></div><small class="muted"><?= (int) $jual['jml'] ?> transaksi</small></div>
  <div class="box"><div class="muted">Total pembelian</div><div class="stat-value"><?= rp($beli['total']) ?></div><small class="muted"><?= (int) $beli['jml'] ?> nota</small></div>
  <div class="box"><div class="muted">Laba kotor</div><div class="stat-value"><?= rp($jual['laba']) ?></div></div>
  <div class="box"><div class="muted">Tunai / digital</div><div class="stat-value fs-18"><?= rp($jual['tunai']) ?><br><?= rp($jual['digital']) ?></div></div>
</div>

<div class="box">
  <h2>Daftar penjualan</h2>
  <div class="table-wrap"><table>
    <tr><th>No. nota</th><th>Tanggal</th><th>Kasir</th><th>Bayar</th><th class="text-right">Total</th><th class="text-right">Laba</th></tr>
    <?php foreach ($transaksi as $p): ?>
      <tr>
        <td><?= e(nomorNota($p['tanggal'], $p['id'])) ?></td>
        <td><?= e($p['tanggal']) ?></td>
        <td><?= e($p['kasir']) ?></td>
        <td><?= e($p['metode']) ?></td>
        <td class="text-right"><?= rp($p['total']) ?></td>
        <td class="text-right"><?= rp($p['laba']) ?></td>
      </tr>
    <?php endforeach ?>
    <?php if (!$transaksi): ?><tr><td colspan="6" class="empty">Tidak ada transaksi pada rentang ini.</td></tr><?php endif ?>
  </table></div>
</div>
