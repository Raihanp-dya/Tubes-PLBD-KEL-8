<?php
/** Layout utama: sidebar + topbar. Variabel: $content, $title, $lowCount */
$menu = [
    ['/',          'Dashboard',   false],
    ['/kasir',     'Kasir (POS)', false],
    ['/stok',      'Stok barang', false],
    ['/pembelian', 'Pembelian',   false],
    ['/laporan',   'Laporan',     true],   // true = khusus pemilik
];
$user = auth_user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title ?? 'Dashboard') ?> | TB Alya</title>
<link rel="stylesheet" href="<?= asset('css/tokens.css') ?>">
<link rel="stylesheet" href="<?= asset('css/base.css') ?>">
<link rel="stylesheet" href="<?= asset('css/layout.css') ?>">
<link rel="stylesheet" href="<?= asset('css/components.css') ?>">
<link rel="stylesheet" href="<?= asset('css/print.css') ?>">
</head>
<body>
<div class="app">
  <aside>
    <div class="logo">TB Alya<i>.</i></div>
    <nav>
      <?php foreach ($menu as [$path, $label, $ownerOnly]): ?>
        <?php if ($ownerOnly && !is_owner()) continue; ?>
        <a href="<?= url($path) ?>" class="<?= current_path() === $path ? 'is-active' : '' ?>">
          <?= e($label) ?>
          <?php if ($path === '/stok' && $lowCount > 0): ?>
            <span class="badge badge--low" title="<?= (int) $lowCount ?> barang perlu restock"><?= (int) $lowCount ?></span>
          <?php endif ?>
        </a>
      <?php endforeach ?>
    </nav>
  </aside>
  <div>
    <div class="topbar">
      <div><b>Toko Bangunan TB Alya</b><br><small>Batu Ampar, Balikpapan Utara</small></div>
      <div class="row m-0">
        <small>Masuk sebagai <b><?= e($user['nama']) ?></b> (<?= e($user['role']) ?>)</small>
        <a class="btn btn--primary" href="<?= url('kasir') ?>">Penjualan baru</a>
        <form class="inline-form" method="post" action="<?= url('logout') ?>">
          <?= csrf_field() ?>
          <button type="submit">Keluar</button>
        </form>
      </div>
    </div>
    <main><?= $content ?></main>
  </div>
</div>
<script src="<?= asset('js/app.js') ?>"></script>
<?php foreach (($scripts ?? []) as $js): ?>
<script src="<?= asset('js/' . $js) ?>"></script>
<?php endforeach ?>
</body>
</html>
