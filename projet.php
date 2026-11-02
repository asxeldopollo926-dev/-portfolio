<?php
require __DIR__ . '/config.php';

$slug = $_GET['p'] ?? '';
$idx = null;
foreach ($projects as $i => $p) if ($p['slug'] === $slug) { $idx = $i; break; }
if ($idx === null) { http_response_code(404); header('Location: index.php#projets'); exit; }

$p = $projects[$idx];
$next = $projects[($idx + 1) % count($projects)];
$pageTitle = $p['title'] . ' — ' . $site['name'];
require __DIR__ . '/includes/header.php';
?>
<main class="case">
  <section class="section case-hero">
    <a href="index.php#projets" class="back mono"><i data-lucide="arrow-left"></i> Tous les projets</a>
    <p class="kicker">0<?= $idx + 1 ?> / <?= e(mb_strtoupper($p['type'])) ?> — <?= e($p['year']) ?></p>
    <h1 class="h1"><span class="scramble" data-text="<?= e(mb_strtoupper($p['title'])) ?>"><?= e(mb_strtoupper($p['title'])) ?></span></h1>
    <p class="hero-sub reveal"><?= e($p['summary']) ?></p>
    <?php if ($p['url']): ?>
      <a href="<?= e($p['url']) ?>" target="_blank" rel="noopener" class="btn btn-outline magnetic">Voir en ligne <i data-lucide="arrow-up-right"></i></a>
    <?php endif; ?>
  </section>

  <section class="section">
    <div class="browser glass reveal">
      <div class="browser-bar"><i></i><i></i><i></i><span class="mono"><?= e($p['url'] ?: $p['slug'] . '.app') ?></span></div>
      <img src="<?= e($p['image']) ?>" alt="Capture — <?= e($p['title']) ?>">
    </div>

    <div class="case-grid">
      <div class="reveal">
        <p class="kicker">LE PROJET</p>
        <p class="lead"><?= e($p['details']) ?></p>
      </div>
      <div class="case-side glass reveal">
        <dl>
          <dt>Client</dt><dd><?= e($p['client']) ?></dd>
          <dt>Type</dt><dd><?= e($p['type']) ?></dd>
          <dt>Année</dt><dd><?= e($p['year']) ?></dd>
          <dt>Stack</dt><dd class="tags"><?php foreach ($p['stack'] as $t): ?><span><?= e($t) ?></span><?php endforeach; ?></dd>
        </dl>
      </div>
    </div>

    <p class="kicker reveal" style="margin-top:4rem">FONCTIONNALITÉS</p>
    <ul class="features">
      <?php foreach ($p['features'] as $k => $f): ?>
        <li class="glass spotlight reveal"><span class="mono">0<?= $k + 1 ?></span><i data-lucide="check"></i><?= e($f) ?></li>
      <?php endforeach; ?>
    </ul>

    <a href="projet.php?p=<?= e($next['slug']) ?>" class="next-project reveal">
      <span class="mono">PROJET SUIVANT</span>
      <span class="h2"><?= e(mb_strtoupper($next['title'])) ?></span>
      <span class="round-btn"><i data-lucide="arrow-right"></i></span>
    </a>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
