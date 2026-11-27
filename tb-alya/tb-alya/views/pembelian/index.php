<?php /** Variabel: $barang, $riwayat, $supplier, $nota, $rowsJson. Baris nota dikelola assets/js/pembelian.js */ ?>
<h1>Pembelian dari supplier</h1>
<p class="sub">Catat nota supplier. Stok bertambah setelah disimpan.</p>
<?php partial('flash') ?>

<div class="grid-tables">
  <form class="box" id="pembelian-form" method="post" action="<?= url('pembelian/simpan') ?>"
        data-rows="<?= e($rowsJson) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="rows" id="rows-json">
    <h2>Nota baru</h2>

    <div class="row">
      <input name="supplier" class="grow" placeholder="Nama supplier / PT" maxlength="100" required value="<?= e($supplier) ?>">
      <input name="nota" class="grow" placeholder="Nomor nota (boleh kosong)" maxlength="50" value="<?= e($nota) ?>">
    </div>

    <div class="row">
      <select id="pb" class="grow" aria-label="Barang">
        <?php foreach ($barang as $b): ?>
          <option value="<?= (int) $b['id'] ?>"
                  data-nama="<?= e($b['nama']) ?>"
                  data-harga="<?= (int) $b['harga_beli'] ?>"><?= e($b['nama']) ?> (<?= e($b['satuan']) ?>)</option>
        <?php endforeach ?>
      </select>
      <input id="pj" class="input-qty" type="number" min="1" placeholder="Jumlah">
      <input id="ph" class="w-120" type="number" min="0" placeholder="Harga beli">
      <button type="button" id="pb-add">Tambah</button>
    </div>

    <div class="msg msg--error" id="pb-error" role="alert" hidden></div>
    <div class="empty" id="pb-empty">Belum ada barang pada nota ini.</div>
    <div id="pb-filled" hidden>
      <div class="table-wrap"><table><tbody id="pb-rows"></tbody></table></div>
      <div class="total"><span>Total</span><span id="pb-total">Rp0</span></div>
      <button type="submit" class="btn btn--primary">Simpan pembelian</button>
    </div>
  </form>

  <div class="box">
    <h2>Riwayat pembelian</h2>
    <?php foreach ($riwayat as $p): ?>
      <div class="row between mb-8">
        <span><?= e($p['supplier']) ?><br><small class="muted"><?= e($p['tanggal']) ?> | <?= $p['no_nota'] !== '' ? e($p['no_nota']) : 'tanpa nomor' ?></small></span>
        <b><?= rp($p['total']) ?></b>
      </div>
    <?php endforeach ?>
    <?php if (!$riwayat): ?><div class="empty">Belum ada pembelian.</div><?php endif ?>
  </div>
</div>
