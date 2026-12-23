<?php
require __DIR__ . '/../inc/layout.php';

page_head('Contact — Nicolás Rivero', 'contact.php', 'Get in touch with Nicolás Rivero, environmental accountability reporter at the Florida Trib.');
?>

<section class="wrap contact-page">
  <?= icon('heron', 'contact-bird') ?>
  <div class="contact-intro">
    <p class="eyebrow">Contact</p>
    <h1>Let’s talk.</h1>
    <p class="lede">Tips, documents, story ideas and speaking invitations are welcome. Email is the best way to reach me.</p>
    <a class="email-big" href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
    <ul class="socials" aria-label="Elsewhere">
      <li><a href="https://x.com/NicolasFuRivero" target="_blank" rel="me noopener"><b>X / Twitter</b> @NicolasFuRivero</a></li>
      <li><a href="https://www.linkedin.com/in/nicol%C3%A1s-rivero-415a12a6/" target="_blank" rel="me noopener"><b>LinkedIn</b> Nicolás Rivero</a></li>
    </ul>
  </div>
</section>

<?php page_foot();
