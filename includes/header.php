<?php
$pageTitle = $pageTitle ?? ($site['name'] . ' — ' . $site['role']);
$isHome = $isHome ?? false;
$base = $isHome ? '' : 'index.php';
$waText = rawurlencode('Bonjour ' . $site['name'] . ', j’ai vu ton portfolio et j’aimerais discuter d’un projet.');
$waLink = 'https://wa.me/' . $site['whatsapp'] . '?text=' . $waText;
?><!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($site['tagline']) ?>">
  <meta name="theme-color" content="#050505">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Doto:wght@600;800&family=JetBrains+Mono:wght@400;500&family=Space+Grotesk:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=4">
  <script>document.documentElement.classList.add('js')</script>
</head>
<body class="<?= $isHome ? 'is-home' : 'is-inner' ?>">
  <div class="noise" aria-hidden="true"></div>
  <div class="cursor-glow" aria-hidden="true"></div>
  <div class="orbs" aria-hidden="true"><i></i><i></i><i></i></div>

  <header class="nav" id="nav">
    <a href="<?= $base ?>#top" class="nav-brand"><?= e($site['name']) ?> <span>DEV</span></a>
    <nav class="nav-links" id="navLinks">
      <a href="<?= $base ?>#stack">Stack</a>
      <a href="<?= $base ?>#projets">Projets</a>
      <a href="<?= $base ?>#process">Méthode</a>
      <a href="<?= $base ?>#contact">Contact</a>
      <a href="<?= e($waLink) ?>" target="_blank" rel="noopener" class="nav-links-wa"><i data-lucide="message-circle"></i> WhatsApp</a>
    </nav>
    <a href="<?= $base ?>#contact" class="btn btn-outline btn-sm nav-cta magnetic">Me contacter <i data-lucide="chevron-right"></i></a>
    <button class="nav-burger" id="burger" aria-label="Ouvrir le menu" aria-expanded="false"><i data-lucide="menu"></i></button>
  </header>

  <!-- Photo qui se déplace au scroll jusqu'au centre du header -->
  <a href="<?= $base ?>#top" class="morph" id="morph" aria-label="Retour en haut">
    <img src="<?= e($site['photo']) ?>" alt="<?= e($site['fullname']) ?>">
    <span class="morph-fx"></span>
    <span class="morph-ring"></span>
  </a>

  <!-- Bouton WhatsApp flottant -->
  <a href="<?= e($waLink) ?>" target="_blank" rel="noopener" class="wa-float" aria-label="Me contacter sur WhatsApp">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M17.47 14.38c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.6-.92-2.2-.24-.58-.49-.5-.67-.5h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.7.63.71.22 1.36.19 1.87.12.57-.09 1.75-.72 2-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35M12.05 21.5h-.01a9.4 9.4 0 0 1-4.8-1.31l-.34-.2-3.56.93.95-3.47-.23-.36a9.39 9.39 0 0 1-1.44-5.01c0-5.19 4.23-9.42 9.43-9.42a9.36 9.36 0 0 1 6.66 2.76 9.36 9.36 0 0 1 2.76 6.67c0 5.2-4.23 9.42-9.42 9.42m8.02-17.44A11.27 11.27 0 0 0 12.05.75C5.8.75.7 5.84.7 12.1c0 2 .52 3.95 1.52 5.67L.6 23.25l5.61-1.47a11.33 11.33 0 0 0 5.83 1.6h.01c6.25 0 11.35-5.1 11.35-11.36 0-3.03-1.18-5.88-3.33-8.02"/></svg>
  </a>
