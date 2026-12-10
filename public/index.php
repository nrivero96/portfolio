<?php
require __DIR__ . '/../inc/layout.php';
require __DIR__ . '/../inc/clips.php';

page_head('Nicolás Rivero — Environmental journalist', 'index.php');
?>

<section class="hero">
  <div class="wrap hero-grid">
    <div class="hero-text">
      <p class="eyebrow"><?= icon('sun') ?>Environmental journalist · Miami</p>
      <h1>Reporting on Florida’s environment and the people in power who shape it.</h1>
      <p class="lede">I’m Nicolás Rivero, an environmental accountability reporter at the <a href="https://floridatrib.org/author/nicolas-rivero/" target="_blank" rel="noopener">Florida Trib</a>, based in my hometown of Miami. Previously, I covered climate change and the environment for the Washington Post, the Miami Herald and Quartz.</p>
      <div class="actions">
        <a href="clips.php" class="btn btn-read">Read my work</a>
        <a href="contact.php" class="btn btn-line">Get in touch</a>
      </div>
    </div>
    <figure class="portrait">
      <?= icon('hero-sun', 'p-sun') ?>
      <img src="img/headshot.jpg" alt="Portrait of Nicolás Rivero" width="900" height="900">
      <?= icon('flamingo', 'p-flamingo') ?>
    </figure>
  </div>
</section>

<section class="wrap section about">
  <?= icon('mangrove', 'about-tree') ?>
  <h2>About</h2>
  <div class="prose">
    <p>My reporting follows the power, money and politics that affect Florida’s environment, from sprawling development to unchecked pollution in our air and water. I also cover the global race to stop the greenhouse gases that cause climate change.</p>
    <p>I’ve been a journalist since I started reporting for my school paper at Coral Gables Senior High. Since then, I’ve written for the Washington Post, the Miami Herald and the Florida Trib, among other publications. My happiest journalism memories include tracking down the high school chess club teammates of a <a href="https://www.miaminewtimes.com/news/rony-abovitzs-magic-leap-may-reshape-your-reality-8803589/">reclusive tech mogul</a>, scaling the dizzying <a href="https://www.miamiherald.com/news/local/environment/climate-change/article271171617.html">20-foot peaks of Miami-Dade County</a> with retired mountain climbers, holding a handful of wriggling larvae at the <a href="https://www.washingtonpost.com/climate-solutions/interactive/2025/bug-farm-insect-protein-innovafeed/">world’s biggest bug farm</a> and diving to see one of South Florida’s <a href="https://www.washingtonpost.com/climate-environment/2026/03/01/florida-coral-reef-port-everglades-army-corps/">last healthy stands of staghorn coral</a>.</p>
    <p>My work has been named a finalist for the Pulitzer Prize for National Reporting and won the Hearst Award for Feature Writing. I’ve participated in reporting fellowships sponsored by the Society of Environmental Journalists, the NYU Stern School of Business, MIT and the Solutions Journalism Network. I was the Knight Foundation innovator-in-residence at the Florida International University Lee Caplin School of Journalism &amp; Media.</p>
  </div>
</section>

<section class="wrap cta">
  <?= icon('manatee', 'cta-manatee') ?>
  <h2>Have a tip or a story idea?</h2>
  <p>I want to hear from people who know what’s happening to Florida’s land, water and air.</p>
  <a href="contact.php" class="btn">Contact me</a>
</section>

<?php page_foot();
