<?php /** Variabel: $q, $status, $kategori, $urut, $kategoriList, $barang */ ?>
<h1>Stok barang</h1>
<p class="sub">Pantau stok per satuan. Gunakan penyesuaian bila stok fisik berbeda dari catatan.</p>
<?php partial('flash') ?>

<div class="box">
  <form class="row" method="get" action="<?= url('stok') ?>">
    <input type="search" name="q" class="grow" placeholder="Cari nama atau kode barang" value="<?= e($q) ?>">
    <select name="status" aria-label="Filter status stok">
      <option value="">Semua status</option>
      <option value="habis" <?= $status === 'habis' ? 'selected' : '' ?>>Habis</option>
      <option value="menipis" <?= $status === 'menipis' ? 'selected' : '' ?>>Menipis</option>
      <option value="aman" <?= $status === 'aman' ? 'selected' : '' ?>>Aman</option>
    </select>
    <select name="kategori" aria-label="Filter kategori">
      <option value="0">Semua kategori</option>
      <?php foreach ($kategoriList as $k): ?>
        <option value="<?= (int) $k['id'] ?>" <?= $kategori === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option>
      <?php endforeach ?>
    </select>
    <select name="urut" aria-label="Urutkan barang">
      <option value="stok_asc" <?= $urut === '' || $urut === 'stok_asc' ? 'selected' : '' ?>>Stok terendah</option>
      <option value="stok_desc" <?= $urut === 'stok_desc' ? 'selected' : '' ?>>Stok tertinggi</option>
      <option value="nama" <?= $urut === 'nama' ? 'selected' : '' ?>>Nama A–Z</option>
      <option value="id" <?= $urut === 'id' ? 'selected' : '' ?>>Sesuai data</option>
    </select>
    <button type="submit">Terapkan</button>
    <?php if ($q !== '' || $status !== '' || $kategori > 0 || $urut !== ''): ?>
      <a class="btn" href="<?= url('stok') ?>">Reset</a>
    <?php endif ?>
  </form>
  <div class="table-wrap"><table>
    <tr>
      <th>Kode</th><th>Barang</th><th>Kategori</th><th>Satuan</th>
      <?php if (is_owner()): ?><th class="text-right">Harga beli</th><?php endif ?>
      <th class="text-right">Harga jual</th><th class="text-right">Stok</th><th>Status</th><th>Sesuaikan stok</th>
    </tr>
    <?php foreach ($barang as $b): $st = status_stok($b['stok'], $b['stok_min']); ?>
      <tr>
        <td><?= e($b['kode']) ?></td>
        <td><?= e($b['nama']) ?><?php if ($b['merek']): ?><br><small class="muted"><?= e($b['merek']) ?></small><?php endif ?></td>
        <td><?= e($b['kategori']) ?></td>
        <td><?= e($b['satuan']) ?></td>
        <?php if (is_owner()): ?><td class="text-right"><?= rp($b['harga_beli']) ?></td><?php endif ?>
        <td class="text-right"><?= rp($b['harga_jual']) ?></td>
        <td class="text-right"><b><?= (int) $b['stok'] ?></b></td>
        <td><span class="badge <?= $st['badge'] ?>"><?= $st['label'] ?></span></td>
        <td>
          <form class="inline-form" method="post" action="<?= url('stok/opname') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
            <input type="hidden" name="q" value="<?= e($q) ?>">
            <input type="hidden" name="status" value="<?= e($status) ?>">
            <input type="hidden" name="kategori" value="<?= (int) $kategori ?>">
            <input type="hidden" name="urut" value="<?= e($urut) ?>">
            <input class="input-qty" type="number" name="stok_fisik" min="0" required
                   placeholder="<?= (int) $b['stok'] ?>" aria-label="Stok fisik <?= e($b['nama']) ?>">
            <button type="submit" class="btn btn--small">Simpan</button>
          </form>
        </td>
      </tr>
    <?php endforeach ?>
  </table></div>
  <?php if (!$barang): ?><div class="empty"><?= ($q !== '' || $status !== '' || $kategori > 0) ? 'Tidak ada barang yang cocok dengan pencarian/filter.' : 'Belum ada barang.' ?></div><?php endif ?>
</div>
