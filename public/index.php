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
    <p>I’ve been a journalist since I started reporting for my school paper at Coral Gables Senior High. Since then, I’ve written for the Washington Post, the Miami Herald and the Florida Trib, among other publications. My happiest journalism memories include tracking down the high school chess club teammates of a <a href="https://www.miaminewtimes.com/news/rony-abovitzs-magic-leap-may-reshape-your-reality-8803589/">reclusive tech mogul</a>, scaling the dizzying <a href="https://www.miamiherald.com/news/local/environment/climate-change/article271171617.html">20-foot peaks of Miami-Dade County</a> with retired mountain climbers, holding a handful of wriggling larvae at the <a href="https://www.washingtonpost.com/climate-solutions/interactive/2025/bug-farm-insect-protein-innovafeed/">world’s biggest bug farm</a>, and diving to see one of South Florida’s <a href="https://www.washingtonpost.com/climate-environment/2026/03/01/florida-coral-reef-port-everglades-army-corps/">last healthy stands of staghorn coral</a>.</p>
    <p>My work was named a finalist for the Pulitzer Prize for National Reporting and won the Hearst Award for Feature Writing. I’ve participated in reporting fellowships sponsored by the Society of Environmental Journalists, the NYU Stern School of Business, MIT and the Solutions Journalism Network. I was the Knight Foundation innovator-in-residence at the Florida International University Lee Caplin School of Journalism &amp; Media.</p>
  </div>
</section>

<section class="wrap section book" aria-labelledby="book-h">
  <?= icon('gator-mud', 'book-gator') ?>
  <h2 id="book-h">I’m writing a book!</h2>
  <figure class="clipping">
    <article class="deal">
      <span class="tape tape-l" aria-hidden="true"></span>
      <span class="tape tape-r" aria-hidden="true"></span>
      <header class="deal-head">
        <span class="deal-pub">Publishers <em>Marketplace</em></span>
        <span class="deal-type">Deal Report</span>
      </header>
      <div class="deal-body">
        <div class="deal-meta">
          <span>Category:&nbsp; Non-fiction: Science/Technology</span>
          <time datetime="2026-12-14">December 14, 2026</time>
        </div>
        <h3 class="deal-title">THE WORLD AFTER TOMORROW&nbsp; <b>By Ruby Mellen, Nicolas Rivero, Dino Grandoni</b></h3>
        <p class="deal-imprint">Imprint: Harmony</p>
        <hr>
        <p class="deal-text">Former climate reporters at the WP and Pulitzer Prize finalists <span class="hl">Ruby Mellen</span>, <span class="hl">Nicolas Rivero</span>, and <span class="hl">Dino Grandoni</span>'s <span class="hl">THE WORLD AFTER TOMORROW</span>: DISPATCHES FROM A WARMING PLANET, in which Mellen examines how extreme weather is changing the ways we build and buy our homes, respond to trauma, and bury our dead; Rivero shows why people have more power to address climate change than many realize, follows scientists working to predict Earth's future, and dives with underwater archaeologists to learn how our ancestors survived sea-level rise at the end of the last Ice Age; and Grandoni investigates the lengths scientists are going to save marine life, tropical birds, and other species, to <span class="hl">Jamia Wilson</span> at <span class="hl">Harmony</span>, for publication in spring 2028 (world).</p>
      </div>
    </article>
  </figure>
</section>

<section class="wrap cta">
  <?= icon('manatee', 'cta-manatee') ?>
  <h2>Have a tip or a story idea?</h2>
  <p>I want to hear from people who know what’s happening to Florida’s land, water and air.</p>
  <a href="contact.php" class="btn">Contact me</a>
</section>

<?php page_foot();
