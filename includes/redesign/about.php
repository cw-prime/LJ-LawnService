<?php
if (!defined('LJ_REDESIGN')) exit;
$milestones = [];
foreach ($about_sections as $entry) {
    if ($entry['section_type'] === 'timeline_item') {
        $milestones[] = decode_section_payload($entry['payload'] ?? '');
    }
}
?>
<section class="story">
  <div>
    <small>St. Louis, Missouri &nbsp; / &nbsp; Since 2013</small>
    <h1>Meet<br>Lawrence<br><em>Jackson.</em></h1>
    <p>It started with a truck and a mower. More than a decade later, you can still find Lawrence out on the route in his orange shirt.</p>
  </div>
  <figure>
    <video controls playsinline preload="none" poster="<?= $assetRoot ?>lawrence.webp" src="<?= $assetRoot ?>route.mp4" aria-label="Lawrence mowing a St. Louis lawn"></video>
    <figcaption>On the route &nbsp; / &nbsp; St. Louis, MO <span>00:12</span></figcaption>
  </figure>
</section>
<section class="spread">
  <h2>From the curb<br>to the back gate.</h2>
  <div>
    <p>Every lawn has its quirks. Maybe the grass thins under the oak, or a narrow gate makes the backyard tricky. Tell Lawrence what’s going on before the first cut.</p>
    <p>A regular visit includes mowing, edging, trimming and clearing clippings off the pavement. For compacted soil, weeds or thin patches, ask about seasonal care.</p>
    <a class="action" href="<?= $links['services'] ?>">Explore services →</a>
  </div>
</section>

<?php if ($milestones): ?>
<section class="spread dark">
  <h2>On the route<br>since 2013.</h2>
  <div class="questions">
    <?php foreach ($milestones as $milestone): ?>
      <details>
        <summary><?= $esc($milestone['year'] ?? '') ?> &nbsp; <?= $esc($milestone['heading'] ?? '') ?></summary>
        <p><?= $esc($milestone['description'] ?? '') ?></p>
      </details>
    <?php endforeach ?>
  </div>
</section>
<?php endif ?>
