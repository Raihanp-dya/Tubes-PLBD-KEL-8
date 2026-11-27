<?php $f = flash_pull(); ?>
<?php if ($f): ?>
  <div class="msg msg--<?= e($f['type']) ?>" role="status"><?= e($f['text']) ?></div>
<?php endif ?>
