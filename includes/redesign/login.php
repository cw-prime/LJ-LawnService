<?php if (!defined('LJ_REDESIGN')) exit; ?>
<section class="access">
  <form method="post" class="sheet">
    <h1>Client login</h1>
    <p>Check your next visit, book service or update your property details.</p>
    <?php foreach ($errors as $error): ?>
      <p class="error" role="alert"><?= $esc($error) ?></p>
    <?php endforeach ?>
    <?php foreach ($flash_messages as $notice): ?>
      <p role="status"><?= $esc($notice['message']) ?></p>
    <?php endforeach ?>
    <input type="hidden" name="csrf_token" value="<?= $esc(get_csrf_token()) ?>">
    <label class="wide">Email address<input name="email" type="email" autocomplete="username" required value="<?= $esc($email) ?>"></label>
    <label class="wide">Password<input name="password" type="password" autocomplete="current-password" required></label>
    <button class="action" type="submit">Sign in →</button>
    <div class="access-links">
      <a href="<?= $links['forgot'] ?>">Forgot password?</a>
      <a href="<?= $links['register'] ?>">Create an account</a>
    </div>
  </form>
</section>
