<?php /** Variabel: $barang, $last, $clearCart. Keranjang dikelola assets/js/kasir.js */ ?>
<h1>Kasir</h1>
<p class="sub">Pilih barang, atur jumlah, lalu simpan. Stok berkurang otomatis.</p>
<?php partial('flash') ?>

<div class="grid-pos" id="kasir" data-clear-cart="<?= $clearCart ? '1' : '0' ?>">
  <div class="box">
    <div class="row">
      <input type="search" id="q" class="grow" placeholder="Cari nama atau kode barang" autocomplete="off">
    </div>
    <div class="items">
      <?php foreach ($barang as $b): ?>
        <button type="button" class="item"
                data-id="<?= (int) $b['id'] ?>"
                data-nama="<?= e($b['nama']) ?>"
                data-satuan="<?= e($b['satuan']) ?>"
                data-harga="<?= (int) $b['harga_jual'] ?>"
                data-stok="<?= (int) $b['stok'] ?>"
                data-cari="<?= e($b['nama'] . ' ' . $b['kode']) ?>"
                <?= $b['stok'] <= 0 ? 'disabled' : '' ?>>
          <b><?= e($b['nama']) ?></b>
          <span><?= e($b['kode']) ?> | stok <?= (int) $b['stok'] ?> <?= e($b['satuan']) ?></span>
          <em><?= rp($b['harga_jual']) ?></em>
        </button>
      <?php endforeach ?>
    </div>
    <div class="empty" id="items-empty" hidden>Barang tidak ditemukan.</div>
  </div>

  <div class="box">
    <h2>Keranjang</h2>
    <form id="kasir-form" method="post" action="<?= url('kasir/simpan') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="cart" id="cart-json">
      <div class="empty" id="cart-empty">Keranjang kosong. Klik barang untuk menambahkan.</div>
      <div id="cart-filled" hidden>
        <div class="table-wrap"><table><tbody id="cart-rows"></tbody></table></div>
        <div class="total"><span>Total</span><span id="cart-total">Rp0</span></div>
        <div class="row">
          <select name="metode" aria-label="Metode bayar">
            <option value="tunai">Tunai</option>
            <option value="digital">Digital</option>
          </select>
          <button type="submit" class="btn btn--primary">Simpan penjualan</button>
        </div>
      </div>
    </form>
    <?php if ($last): partial('nota', ['sale' => $last]); endif ?>
  </div>
</div>
