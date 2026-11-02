<?php
require __DIR__ . '/config.php';
$isHome = true;
require __DIR__ . '/includes/header.php';

/* Monogramme « A » en matrice de points */
$glyph = [
    '.###.',
    '#...#',
    '#...#',
    '#####',
    '#...#',
    '#...#',
    '#...#',
];
?>
<main id="top">

  <!-- ===================== HERO ===================== -->
  <section class="hero">
    <!-- zone de départ de la photo (la photo elle-même est .morph, dans le header) -->
    <div class="hero-photo-anchor" id="photoAnchor" aria-hidden="true"></div>
    <canvas class="dot-field" id="dotField" aria-hidden="true"></canvas>

    <!-- icônes flottantes -->
    <div class="floaters" aria-hidden="true">
      <span class="chip" style="--x:58%;--y:22%;--d:0s"><img src="https://cdn.simpleicons.org/php/ffffff" alt=""></span>
      <span class="chip" style="--x:84%;--y:70%;--d:-2s"><img src="https://cdn.simpleicons.org/flutter/ffffff" alt=""></span>
      <span class="chip" style="--x:52%;--y:74%;--d:-4s"><img src="https://cdn.simpleicons.org/vuedotjs/ffffff" alt=""></span>
      <span class="chip" style="--x:90%;--y:14%;--d:-1s"><img src="https://cdn.simpleicons.org/javascript/ffffff" alt=""></span>
      <span class="chip sm" style="--x:66%;--y:88%;--d:-3s"><i data-lucide="code-xml"></i></span>
      <span class="chip sm" style="--x:47%;--y:40%;--d:-5s"><i data-lucide="smartphone"></i></span>
    </div>

    <div class="hero-inner">
      <div class="dot-logo" aria-hidden="true">
        <?php foreach ($glyph as $r => $row): foreach (str_split($row) as $c => $ch): ?>
          <span class="<?= $ch === '#' ? 'on' : '' ?>" style="--r:<?= $r ?>;--c:<?= $c ?>"></span>
        <?php endforeach; endforeach; ?>
        <i class="spark" style="--x:6;--y:0"></i><i class="spark" style="--x:7;--y:1"></i><i class="spark" style="--x:6.5;--y:6"></i>
      </div>

      <p class="eyebrow reveal"><span class="pulse"></span> <?= e(mb_strtoupper($site['role'])) ?> / <?= e(mb_strtoupper($site['location'])) ?></p>

      <h1 class="hero-title">
        <span class="scramble" data-text="JE CODE DES">JE CODE DES</span><br>
        <span class="scramble" data-text="IDÉES QUI">IDÉES QUI</span><br>
        <span class="scramble accent-text" data-text="PRENNENT VIE.">PRENNENT VIE.</span>
      </h1>
      <p class="hero-sub reveal"><?= e($site['tagline']) ?></p>

      <div class="hero-actions reveal">
        <a href="#projets" class="btn btn-outline magnetic">Explorer mes projets <i data-lucide="chevron-right"></i></a>
        <?php if ($site['cv']): ?>
          <a href="<?= e($site['cv']) ?>" class="btn btn-ghost magnetic" download><span class="btn-ring"><i data-lucide="download"></i></span> Télécharger CV</a>
        <?php else: ?>
          <a href="#contact" class="btn btn-ghost magnetic"><span class="btn-ring"><i data-lucide="play"></i></span> Lancer un projet</a>
        <?php endif; ?>
      </div>
    </div>

    <aside class="widgets">
      <div class="widget glass reveal">
        <div class="widget-head"><span>PROJETS LIVRÉS</span><i data-lucide="ellipsis"></i></div>
        <div class="widget-num" data-count="<?= count($projects) ?>">00</div>
        <div class="bars"><?php for ($i = 0; $i < 28; $i++): ?><i style="--h:<?= rand(20, 100) ?>%"></i><?php endfor; ?></div>
      </div>
      <div class="widget glass reveal">
        <div class="widget-head"><span>EN COURS</span><i data-lucide="ellipsis"></i></div>
        <div class="widget-num" data-count="<?= count($wip) ?>">00</div>
        <svg class="spark-line" viewBox="0 0 120 30" preserveAspectRatio="none"><path d="M0 22 L10 20 L18 24 L26 14 L34 18 L42 8 L50 16 L58 12 L66 20 L74 6 L82 15 L90 11 L98 19 L106 9 L120 13"/></svg>
      </div>
      <div class="widget glass reveal">
        <div class="widget-head"><span>COTONOU</span><span class="status-dot <?= $site['available'] ? 'ok' : '' ?>"></span></div>
        <div class="widget-num small" id="clock">--:--</div>
        <p class="widget-foot"><?= $site['available'] ? 'Disponible pour missions' : 'Agenda complet' ?></p>
      </div>
    </aside>

    <a href="#stack" class="scroll-hint" aria-label="Défiler"><i data-lucide="mouse"></i></a>
  </section>

  <!-- ===================== STACK ===================== -->
  <section class="section" id="stack">
    <div class="section-head">
      <div>
        <p class="kicker">02 / STACK TECHNIQUE</p>
        <h2 class="h2 reveal">UN DÉVELOPPEUR. CHAQUE ÉCRAN.</h2>
      </div>
      <p class="section-aside reveal">Du serveur PHP au mobile Flutter — une seule personne pour tout ton produit.</p>
    </div>

    <div class="grid-net reveal">
      <div class="cell img"><img src="assets/img/projects/consilium.png" alt="" loading="lazy"></div>
      <div class="cell plus"></div>
      <?php foreach (array_slice($skills, 0, 2) as $s): ?>
        <div class="cell skill" tabindex="0">
          <img src="https://cdn.simpleicons.org/<?= e($s['icon']) ?>/ffffff" alt="" class="skill-ico" loading="lazy">
          <span class="skill-name"><?= e($s['name']) ?></span>
          <div class="skill-meta"><p><?= e($s['desc']) ?></p><div class="meter"><i style="--v:<?= (int)$s['level'] ?>%"></i></div></div>
        </div>
      <?php endforeach; ?>
      <div class="cell plus"></div>
      <div class="cell plus"></div>
      <?php foreach (array_slice($skills, 2) as $k => $s): ?>
        <div class="cell skill" tabindex="0">
          <img src="https://cdn.simpleicons.org/<?= e($s['icon']) ?>/ffffff" alt="" class="skill-ico" loading="lazy">
          <span class="skill-name"><?= e($s['name']) ?></span>
          <div class="skill-meta"><p><?= e($s['desc']) ?></p><div class="meter"><i style="--v:<?= (int)$s['level'] ?>%"></i></div></div>
        </div>
        <?php if ($k === 0): ?><div class="cell plus"></div><?php endif; ?>
      <?php endforeach; ?>
      <div class="cell img red"><img src="assets/img/projects/numa.png" alt="" loading="lazy"></div>
    </div>

    <div class="marquee" aria-hidden="true">
      <div class="marquee-track">
        <?php for ($k = 0; $k < 2; $k++): foreach ($stack as $t): ?>
          <span><?= e($t) ?></span><i>✳</i>
        <?php endforeach; endfor; ?>
      </div>
    </div>
  </section>

  <!-- ===================== PROJETS ===================== -->
  <section class="section" id="projets">
    <div class="section-head">
      <div>
        <p class="kicker">03 / PROJETS RÉALISÉS</p>
        <h2 class="h2 reveal">DU BESOIN AU PRODUIT.</h2>
      </div>
      <div class="filters reveal" role="tablist">
        <button class="active" data-filter="all">Tous</button>
        <button data-filter="web">Sites web</button>
        <button data-filter="app">Applications</button>
      </div>
    </div>

    <div class="projects">
      <?php foreach ($projects as $i => $p): ?>
        <a href="projet.php?p=<?= e($p['slug']) ?>" class="project glass spotlight tilt reveal" data-cat="<?= e($p['cat']) ?>">
          <span class="beam" aria-hidden="true"></span>
          <div class="project-shot"><img src="<?= e($p['image']) ?>" alt="Capture — <?= e($p['title']) ?>" loading="lazy"></div>
          <div class="project-body">
            <div class="project-top">
              <span class="mono">0<?= $i + 1 ?> / <?= e(mb_strtoupper($p['type'])) ?></span>
              <span class="mono"><?= e($p['year']) ?></span>
            </div>
            <h3><?= e($p['title']) ?></h3>
            <p><?= e($p['summary']) ?></p>
            <div class="project-foot">
              <div class="tags"><?php foreach ($p['stack'] as $t): ?><span><?= e($t) ?></span><?php endforeach; ?></div>
              <span class="round-btn"><i data-lucide="arrow-up-right"></i></span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if ($wip): ?>
    <div class="wip">
      <p class="kicker reveal"><span class="pulse red"></span> EN COURS DE RÉALISATION</p>
      <div class="wip-grid">
        <?php foreach ($wip as $w): ?>
          <div class="wip-card glass spotlight reveal">
            <div class="project-top"><span class="mono"><?= e($w['stack']) ?></span><span class="mono accent"><?= (int)$w['progress'] ?>%</span></div>
            <h3><?= e($w['title']) ?></h3>
            <p><?= e($w['desc']) ?></p>
            <div class="meter big"><i style="--v:<?= (int)$w['progress'] ?>%"></i></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </section>

  <!-- ===================== MÉTHODE + CTA ===================== -->
  <section class="section process-wrap" id="process">
    <canvas id="silk" class="silk" aria-hidden="true"></canvas>
    <div class="section-head">
      <div>
        <p class="kicker">04 / MÉTHODE</p>
        <h2 class="h2 reveal">DE L’IDÉE AU CODE.</h2>
      </div>
    </div>
    <div class="process">
      <?php foreach ($process as $s): ?>
        <div class="step glass spotlight reveal">
          <span class="mono"><?= e($s['n']) ?></span>
          <div class="step-ico"><i data-lucide="<?= e($s['icon']) ?>"></i></div>
          <h3><?= e(mb_strtoupper($s['title'])) ?></h3>
          <p><?= e($s['desc']) ?></p>
          <span class="round-btn"><i data-lucide="arrow-right"></i></span>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="cta reveal">
      <h2 class="h2">CONSTRUISONS UN WEB<br>PLUS RÉACTIF.</h2>
      <a href="#contact" class="btn btn-red shimmer magnetic">Démarrer un projet <i data-lucide="chevron-right"></i></a>
    </div>
  </section>

  <!-- ===================== CONTACT ===================== -->
  <section class="section" id="contact">
    <div class="section-head">
      <div>
        <p class="kicker">05 / CONTACT</p>
        <h2 class="h2 reveal">PARLONS DE TON PROJET.</h2>
      </div>
    </div>

    <p class="lead contact-lead reveal">Site vitrine, plateforme de gestion, application mobile&nbsp;? Écris-moi directement — je réponds vite.</p>

    <div class="contact-cards">
      <a href="<?= e($waLink) ?>" target="_blank" rel="noopener" class="contact-card wa glass spotlight tilt reveal">
        <span class="beam" aria-hidden="true"></span>
        <span class="contact-ico float-y">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M17.47 14.38c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.6-.92-2.2-.24-.58-.49-.5-.67-.5h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.7.63.71.22 1.36.19 1.87.12.57-.09 1.75-.72 2-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35M12.05 21.5h-.01a9.4 9.4 0 0 1-4.8-1.31l-.34-.2-3.56.93.95-3.47-.23-.36a9.39 9.39 0 0 1-1.44-5.01c0-5.19 4.23-9.42 9.43-9.42a9.36 9.36 0 0 1 6.66 2.76 9.36 9.36 0 0 1 2.76 6.67c0 5.2-4.23 9.42-9.42 9.42m8.02-17.44A11.27 11.27 0 0 0 12.05.75C5.8.75.7 5.84.7 12.1c0 2 .52 3.95 1.52 5.67L.6 23.25l5.61-1.47a11.33 11.33 0 0 0 5.83 1.6h.01c6.25 0 11.35-5.1 11.35-11.36 0-3.03-1.18-5.88-3.33-8.02"/></svg>
        </span>
        <span class="mono">WHATSAPP · RÉPONSE RAPIDE</span>
        <span class="contact-value"><?= e($site['phone']) ?></span>
        <span class="contact-go">Discuter sur WhatsApp <span class="round-btn"><i data-lucide="arrow-up-right"></i></span></span>
      </a>

      <a href="mailto:<?= e($site['email']) ?>?subject=<?= rawurlencode('Projet — via ton portfolio') ?>" class="contact-card mail glass spotlight tilt reveal">
        <span class="beam" aria-hidden="true"></span>
        <span class="contact-ico float-y" style="animation-delay:-1.5s"><i data-lucide="mail"></i></span>
        <span class="mono">EMAIL</span>
        <span class="contact-value"><?= e($site['email']) ?></span>
        <span class="contact-go">Envoyer un email <span class="round-btn"><i data-lucide="arrow-up-right"></i></span></span>
      </a>
    </div>

    <p class="contact-loc mono reveal"><i data-lucide="map-pin"></i> <?= e($site['location']) ?> — disponible à distance partout</p>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
