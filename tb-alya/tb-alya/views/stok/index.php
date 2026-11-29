<?php /** Variabel: $q, $barang */ ?>
<h1>Stok barang</h1>
<p class="sub">Pantau stok per satuan. Gunakan penyesuaian bila stok fisik berbeda dari catatan.</p>
<?php partial('flash') ?>

<div class="box">
  <form class="row" method="get" action="<?= url('stok') ?>">
    <input type="search" name="q" class="grow" placeholder="Cari barang" value="<?= e($q) ?>">
    <button type="submit">Cari</button>
  </form>
  <div class="table-wrap"><table>
    <tr>
      <th>Kode</th><th>Barang</th><th>Kategori</th><th>Satuan</th>
      <?php if (is_owner()): ?><th class="text-right">Harga beli</th><?php endif ?>
      <th class="text-right">Harga jual</th><th class="text-right">Stok</th><th>Status</th><th>Sesuaikan stok</th>
    </tr>
    <?php foreach ($barang as $b): $low = $b['stok'] <= $b['stok_min']; ?>
      <tr>
        <td><?= e($b['kode']) ?></td>
        <td><?= e($b['nama']) ?><?php if ($b['merek']): ?><br><small class="muted"><?= e($b['merek']) ?></small><?php endif ?></td>
        <td><?= e($b['kategori']) ?></td>
        <td><?= e($b['satuan']) ?></td>
        <?php if (is_owner()): ?><td class="text-right"><?= rp($b['harga_beli']) ?></td><?php endif ?>
        <td class="text-right"><?= rp($b['harga_jual']) ?></td>
        <td class="text-right"><b><?= (int) $b['stok'] ?></b></td>
        <td><span class="badge <?= $low ? 'badge--low' : 'badge--ok' ?>"><?= $low ? 'Menipis' : 'Aman' ?></span></td>
        <td>
          <form class="inline-form" method="post" action="<?= url('stok/opname') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
            <input type="hidden" name="q" value="<?= e($q) ?>">
            <input class="input-qty" type="number" name="stok_fisik" min="0" required
                   placeholder="<?= (int) $b['stok'] ?>" aria-label="Stok fisik <?= e($b['nama']) ?>">
            <button type="submit" class="btn btn--small">Simpan</button>
          </form>
        </td>
      </tr>
    <?php endforeach ?>
  </table></div>
  <?php if (!$barang): ?><div class="empty">Barang tidak ditemukan.</div><?php endif ?>
</div>
