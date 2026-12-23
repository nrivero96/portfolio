<?php
require __DIR__ . '/../inc/layout.php';
require __DIR__ . '/../inc/clips.php';

page_head('Clips — Nicolás Rivero', 'clips.php', 'Reporting by Nicolás Rivero for the Florida Trib, the Washington Post, National Geographic, the Miami Herald, Quartz and Miami New Times, grouped by theme.');
?>

<section class="page-intro wrap">
  <h1>Clips</h1>
  <nav class="filters" aria-label="Jump to theme">
    <?php foreach ($THEMES as $k => $t): ?>
      <a class="t-<?= e($k) ?>" href="#<?= e($k) ?>"><?= icon(THEME_ICONS[$k] ?? 'palm', 'ico-' . (THEME_ICONS[$k] ?? 'palm')) ?><?= e($t['title']) ?></a>
    <?php endforeach; ?>
  </nav>
</section>

<?php foreach ($THEMES as $k => $t):
    $items = array_values(array_filter($CLIPS, fn($c) => $c['theme'] === $k));
    if (!$items) continue;
?>
  <section class="wrap theme-section t-<?= e($k) ?>" id="<?= e($k) ?>">
    <div class="theme-head">
      <h2><span class="th-critter"><?= icon(THEME_ICONS[$k] ?? 'palm', 'ico-' . (THEME_ICONS[$k] ?? 'palm')) ?></span><?= e($t['title']) ?></h2>
    </div>
    <div class="clip-grid">
      <?php foreach ($items as $c) clip_card($c, $OUTLETS); ?>
    </div>
  </section>
<?php endforeach; ?>

<?php page_foot();
