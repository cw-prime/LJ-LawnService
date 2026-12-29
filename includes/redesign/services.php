<?php
if (!defined('LJ_REDESIGN')) exit;

// Honor published service cards and FAQs without inheriting the previous page layout.
$catalog = [];
$faqs = [];
foreach ($services_sections as $entry) {
    $item = decode_section_payload($entry['payload'] ?? '');
    if ($entry['section_type'] === 'service_card' && !empty($item['name'])) {
        $catalog[] = $item;
    } elseif ($entry['section_type'] === 'faq' && !empty($item['question']) && !empty($item['answer'])) {
        $faqs[] = $item;
    }
}
if (!$catalog) $catalog = $fallback_services;
$codes = [
    'lawn mowing' => 'mowing', 'mowing' => 'mowing',
    'fertilization' => 'fertilization', 'aeration' => 'aeration', 'weed control' => 'weed-control'
];
$descriptions = [
    'mowing' => 'For an even cut and clean edges.',
    'fertilization' => 'For slow growth or fading color.',
    'aeration' => 'For hard soil where water pools.',
    'weed-control' => 'For unwanted growth in the grass.'
];
?>
<section class="banner">
  <small>St. Louis lawn care</small>
  <h1>What does your<br><em>yard need?</em></h1>
</section>
<section class="catalog" aria-label="Services and starting prices">
  <?php foreach ($catalog as $i => $card):
    $code = $codes[strtolower(trim($card['name']))] ?? 'other';
    $id = $code === 'other' ? 'service-' . $i : $code;
    $caption = $descriptions[$code] ?? $card['tagline'] ?? 'Lawn care';
  ?>
    <article id="<?= $id ?>">
      <div>
        <small><?= sprintf('%02d', $i + 1) ?> / <?= $esc($caption) ?></small>
        <h2><?= $esc($card['name']) ?></h2>
      </div>
      <ul>
        <?php foreach ($card['items'] ?? [] as $item): ?>
          <li><?= $esc($item) ?></li>
        <?php endforeach ?>
      </ul>
      <div>
        <?php if (!empty($card['price'])): ?><strong><?= $esc($card['price']) ?></strong><?php endif ?>
        <a href="<?= $links['contact'] ?>?service=<?= $code ?>#form" aria-label="Request a quote for <?= $esc($card['name']) ?>">Request a quote ↗</a>
      </div>
    </article>
  <?php endforeach ?>
</section>
<section class="spread dark" id="faq">
  <div>
    <small>Seasonal care</small>
    <h2>Mix and match.</h2>
    <a class="action" href="<?= $links['contact'] ?>?service=package#form">Ask about a package →</a>
  </div>
  <div class="questions">
    <?php if ($faqs): ?>
      <?php foreach ($faqs as $faq): ?>
        <details><summary><?= $esc($faq['question']) ?></summary><p><?= $esc($faq['answer']) ?></p></details>
      <?php endforeach ?>
    <?php else: ?>
      <details open>
        <summary>Can I combine services?</summary>
        <p>Yes. Pair a regular cut with fertilization, weed control or aeration. Tell us which jobs to include when you request a seasonal quote.</p>
      </details>
      <details>
        <summary>What if I have kids or pets?</summary>
        <p>Let Lawrence know before the visit. He can explain which products will be used and when everyone can return to the yard.</p>
      </details>
    <?php endif ?>
  </div>
</section>
