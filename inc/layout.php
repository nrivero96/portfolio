<?php
ini_set('display_errors', '0');

const SITE_EMAIL = 'nicolas.rivero@floridatrib.org';

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

require __DIR__ . '/icons.php';

function page_head(string $title, string $active, string $desc = ''): void {
    $desc = $desc ?: 'Nicolás Rivero is an environmental accountability reporter at the Florida Trib, based in Miami. Previously at the Washington Post, the Miami Herald and Quartz.';
    $nav = ['index.php' => 'Home', 'clips.php' => 'Clips', 'contact.php' => 'Contact'];
    ?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:type" content="website">
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'><rect width='64' height='64' rx='20' fill='%230b7a75'/><text x='32' y='44' font-family='Georgia,serif' font-size='32' font-weight='bold' fill='%23ffd166' text-anchor='middle'>NR</text></svg>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght,SOFT,WONK@9..144,400..800,0..100,0..1&family=DM+Sans:opsz,wght@9..40,400..700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css?v=<?= (int) @filemtime(__DIR__ . '/../public/style.css') ?>">
</head>
<body>
<?php icon_sprite(); ?>
<header class="site-header">
  <div class="wrap header-in">
    <a href="index.php" class="wordmark"><?= icon('flamingo', 'wm-bird') ?>Nicolás Rivero</a>
    <nav aria-label="Main">
      <?php foreach ($nav as $href => $label): ?>
        <a href="<?= e($href) ?>"<?= $active === $href ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<main>
<?php
}

function page_foot(): void {
    ?>
</main>
<footer class="site-footer">
  <?= wave('wave-top') ?>
  <div class="footer-palms" aria-hidden="true"><?= icon('palm', 'fp1') ?><?= icon('palm', 'fp2') ?><?= icon('palm', 'fp3') ?></div>
  <div class="wrap footer-in">
    <div>
      <p class="footer-name">Nicolás Rivero</p>
      <p>Environmental accountability reporter · Miami, Florida</p>
    </div>
    <div class="footer-links">
      <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
      <a href="https://x.com/NicolasFuRivero" rel="me noopener" target="_blank">@NicolasFuRivero</a>
    </div>
  </div>
</footer>
</body>
</html>
<?php
}

function clip_card(array $c, array $outlets, bool $showMark = true): void {
    $classes = 'clip outlet-' . $c['outlet'] . ' t-' . $c['theme'] . (!empty($c['highlight']) ? ' is-highlight' : '');
    ?>
    <article class="<?= e($classes) ?>">
      <p class="clip-meta">
        <span class="outlet"><?= e($outlets[$c['outlet']]) ?></span>
        <?php if ($d = clip_date($c['date'])): ?><time datetime="<?= e($c['date']) ?>"><?= e($d) ?></time><?php endif; ?>
      </p>
      <h3><a class="stretch" href="<?= e($c['url']) ?>" target="_blank" rel="noopener"><?= e($c['title']) ?></a></h3>
      <p class="dek"><?= e($c['dek']) ?></p>
      <div class="clip-foot">
        <span class="read">Read story <span aria-hidden="true">↗</span></span>
        <?php if (!empty($c['followup'])): ?>
          <a class="followup" href="<?= e($c['followup']['url']) ?>" target="_blank" rel="noopener"><?= e($c['followup']['label']) ?> ↗</a>
        <?php endif; ?>
        <?php if (!empty($c['note'])): $n = $c['note']; ?>
          <p class="followup prize-note"><?= e($n['before']) ?><a href="<?= e($n['url']) ?>" target="_blank" rel="noopener"><?= e($n['link']) ?></a><?= e($n['after']) ?></p>
        <?php endif; ?>
      </div>
    </article>
    <?php
}
