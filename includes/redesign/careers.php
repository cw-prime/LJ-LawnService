<?php
if (!defined('LJ_REDESIGN')) exit;
$submitted = static fn($key) => $esc($_POST[$key] ?? '');
?>
<section class="intake crew">
  <div>
    <small>Careers / St. Louis</small>
    <h1>Join the<br><em>crew.</em></h1>
    <?php if ($positions): ?>
      <p>Like working outdoors? Pick an opening to apply for a spot on Lawrence’s St. Louis routes. Training is provided.</p>
      <?php foreach ($positions as $position): ?>
        <a class="opening" href="#apply" data-position="<?= $esc($position['title']) ?>">
          <strong><?= $esc($position['title']) ?></strong>
          <?= $esc($position['description']) ?>
        </a>
      <?php endforeach ?>
    <?php else: ?>
      <p>We have no current openings. Check back for seasonal work.</p>
    <?php endif ?>
  </div>
  <?php if (!empty($_SESSION['application_received'])): ?>
    <?php unset($_SESSION['application_received']); ?>
    <div class="sheet" id="apply" role="status">
      <h2>Thanks for applying.</h2>
      <p>We received your application.</p>
      <a href="<?= $links['home'] ?>" class="more">Back to home →</a>
    </div>
  <?php elseif ($positions): ?>
  <form id="apply" class="sheet" action="#apply" method="post">
    <h2>Apply now</h2>
    <input type="hidden" name="csrf_token" value="<?= $esc($csrf_token) ?>">
    <?php if (isset($application_error)): ?><p role="alert" class="error"><?= $esc($application_error) ?></p><?php endif ?>
    <label class="wide">Full name<input required name="full_name" autocomplete="name" maxlength="180" value="<?= $submitted('full_name') ?>"></label>
    <label>Email<input name="email" type="email" required autocomplete="email" maxlength="180" value="<?= $submitted('email') ?>"></label>
    <label>Phone<input name="phone" type="tel" required autocomplete="tel" maxlength="50" value="<?= $submitted('phone') ?>"></label>
    <label>Position<select name="role" required>
      <option value="">Choose a position</option>
      <?php foreach ($positions as $position): ?>
        <option <?= ($_POST['role'] ?? '') === $position['title'] ? 'selected' : '' ?>><?= $esc($position['title']) ?></option>
      <?php endforeach ?>
    </select></label>
    <label>Availability<select name="availability">
      <option value="">Choose availability</option>
      <?php foreach (['Weekdays','Weekends','Weekdays + Weekends'] as $availability): ?>
        <option <?= ($_POST['availability'] ?? '') === $availability ? 'selected' : '' ?>><?= $availability ?></option>
      <?php endforeach ?>
    </select></label>
    <label class="wide">Experience (optional)<textarea rows="5" name="experience" placeholder="What kind of outdoor work have you done?"><?= $submitted('experience') ?></textarea></label>
    <button class="action" type="submit">Submit application →</button>
  </form>
  <?php endif ?>
</section>
