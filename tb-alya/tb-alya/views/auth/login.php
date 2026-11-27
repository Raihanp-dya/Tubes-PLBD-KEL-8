<form class="box" method="post" action="<?= url('login') ?>">
  <div class="logo">TB Alya<i>.</i></div>
  <p class="sub">Masuk untuk membuka dashboard toko.</p>
  <?php partial('flash') ?>
  <?= csrf_field() ?>
  <label class="field">Nama pengguna
    <input name="username" autocomplete="username" required autofocus>
  </label>
  <label class="field">Kata sandi
    <input name="password" type="password" autocomplete="current-password" required>
  </label>
  <button type="submit" class="btn btn--primary">Masuk</button>
</form>
