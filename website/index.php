<?php
require __DIR__ . '/config.php';
$c = load_content();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($c['site_name']) ?></title>
<link rel="stylesheet" href="assets/style.css">
<style>
:root {
  --main: <?= e($c['color_main']) ?>;
  --accent: <?= e($c['color_accent']) ?>;
  --bg: <?= e($c['color_bg']) ?>;
}
</style>
</head>
<body>

<header class="nav">
  <a class="brand" href="#top"><?= e($c['site_name']) ?></a>
  <button class="menu-btn" id="menuBtn" aria-label="Buka menu">Menu</button>
  <nav id="menu">
    <a href="#tentang"><?= e($c['about_title']) ?></a>
    <a href="#menu-andalan"><?= e($c['services_title']) ?></a>
    <a href="#kontak"><?= e($c['contact_title']) ?></a>
  </nav>
</header>

<main id="top">
  <section class="hero">
    <div class="hero-text">
      <p class="tagline"><?= e($c['tagline']) ?></p>
      <h1><?= e($c['hero_title']) ?></h1>
      <p><?= e($c['hero_text']) ?></p>
      <a class="btn" href="#menu-andalan"><?= e($c['hero_button']) ?></a>
    </div>
    <?php if ($c['hero_image']): ?>
      <img class="hero-img" src="uploads/<?= e($c['hero_image']) ?>" alt="<?= e($c['site_name']) ?>">
    <?php endif; ?>
  </section>

  <section id="tentang" class="section narrow">
    <h2><?= e($c['about_title']) ?></h2>
    <p><?= nl2br(e($c['about_text'])) ?></p>
  </section>

  <section id="menu-andalan" class="section">
    <h2><?= e($c['services_title']) ?></h2>
    <div class="list">
      <?php foreach ($c['services'] as $s): ?>
        <div class="item">
          <div>
            <h3><?= e($s['name']) ?></h3>
            <p><?= e($s['desc']) ?></p>
          </div>
          <span class="price"><?= e($s['price']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="kontak" class="section narrow">
    <h2><?= e($c['contact_title']) ?></h2>
    <p><?= e($c['address']) ?></p>
    <p><?= e($c['phone']) ?></p>
    <p><a href="mailto:<?= e($c['email']) ?>"><?= e($c['email']) ?></a></p>
  </section>
</main>

<footer>
  <p><?= e($c['footer']) ?></p>
  <a class="admin-link" href="admin/">Admin</a>
</footer>

<script src="assets/script.js"></script>
</body>
</html>
