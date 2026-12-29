<?php
if (!defined('LJ_REDESIGN')) exit;
$contact = [];
foreach ($contact_sections as $entry) {
    if ($entry['section_type'] === 'contact_info') {
        $contact = decode_section_payload($entry['payload'] ?? '');
        break;
    }
}
$phone = !empty($contact['phone']) ? $contact['phone'] : (defined('BUSINESS_PHONE') ? BUSINESS_PHONE : '314-557-6660');
$tel = preg_replace('/[^0-9]/', '', $phone);
if (strlen($tel) === 10) $tel = '1' . $tel;
$inbox = !empty($contact['email']) ? $contact['email'] : (defined('BUSINESS_EMAIL') ? BUSINESS_EMAIL : 'service@ljlawnservice-stl.com');
$hours = !empty($contact['hours']) ? $contact['hours'] : ['Monday–Saturday, 7 am–7 pm'];
?>
<section class="intake">
 <div>
  <small>St. Louis, Missouri</small>
  <h1>Tell us about<br><em>your yard.</em></h1>
  <p>Need a regular cut or help with a problem spot? Give us a call or request a free quote.</p>
  <address>
   <a href="tel:+<?= $tel ?>"><?= $esc($phone) ?></a>
   <a href="mailto:<?= $esc($inbox) ?>"><?= $esc($inbox) ?></a>
   <?= implode('<br>', array_map($esc, $hours)) ?>
  </address>
  <a class="more" href="<?= $links['home'] ?>#area">Check our service area ↗</a>
  <img class="riverfront" src="<?= $assetRoot ?>riverfront.svg" width="620" height="260" alt="">
 </div>
 <form class="sheet" id="form" method="post" enctype="multipart/form-data" action="#form">
  <h2>Free quote</h2>
  <?php if ($form_message_display): ?><div role="alert"><?= $form_message_display ?></div><?php endif ?>
  <input type="hidden" name="csrf_token" value="<?= $esc($csrf_token) ?>">
  <input type="hidden" name="form_timestamp" value="<?= time() ?>">
  <input type="text" name="website" hidden tabindex="-1" autocomplete="off" aria-label="Leave blank">
  <label>Full name<input required name="name" minlength="2" maxlength="100" autocomplete="name" value="<?= $esc($form_name) ?>"></label>
  <label>Phone<input required type="tel" name="phone" autocomplete="tel" value="<?= $esc($form_phone) ?>"></label>
  <label class="wide">Email<input required type="email" name="email" autocomplete="email" value="<?= $esc($form_email) ?>"></label>
  <label class="wide">Service address<input required name="address" autocomplete="street-address" placeholder="Street, city and ZIP code" value="<?= $esc($form_address) ?>"></label>
  <label>Service<select required name="service" id="service">
   <option value="">Choose a service</option>
   <?php foreach (['mowing'=>'Lawn mowing','fertilization'=>'Fertilization','aeration'=>'Aeration','weed-control'=>'Weed control','package'=>'Service package','other'=>'Other'] as $value=>$label): ?>
    <option value="<?= $value ?>" <?= $form_service === $value ? 'selected' : '' ?>><?= $label ?></option>
   <?php endforeach ?>
  </select></label>
  <label>Property size<select name="property_size" required>
   <option value="">Choose a size</option>
   <?php foreach (['small'=>'Under 5,000 sq ft','medium'=>'5,000–10,000 sq ft','large'=>'Over 10,000 sq ft'] as $value=>$label): ?>
    <option value="<?= $value ?>" <?= $form_property_size === $value ? 'selected' : '' ?>><?= $label ?></option>
   <?php endforeach ?>
  </select></label>
  <label class="wide">Notes (optional)<textarea name="message" rows="3"><?= $esc($form_message) ?></textarea></label>
  <label class="wide">Lawn photos (optional, up to 3 at 5 MB each)<input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple></label>
  <button class="action" type="submit">Get my free quote →</button>
 </form>
</section>
