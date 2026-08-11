<?php
declare(strict_types=1);
require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navigation.php';
?>

<main id="top">

  <!-- 01 — HERO -->
  <section class="hero">
    <div class="wrap">
      <div class="hero-mark">
        <span>UTENGA CREATIVE STUDIOS</span>
        <span>·</span>
        <span>TANZANIA</span>
        <span>·</span>
        <span>EST. IN PUBLIC</span>
      </div>

      <h1 data-reveal>Games on one side.<br>Intelligence on <em>the other</em>.</h1>

      <p class="hero-lead" data-reveal>
        We build the seam between them — a small, founder-led studio out of Tanzania
        running two connected practices: <strong>Utenga Game Studio</strong> and
        <strong>Utenga Intelligence Labs</strong>.
      </p>

      <div class="hero-ctas" data-reveal>
        <a href="#lab" class="btn btn-primary" data-magnetic>See the lab <span class="btn-arrow">→</span></a>
        <a href="#worlds" class="btn btn-ghost" data-magnetic>Read the ecosystem</a>
      </div>

      <div class="hero-seam" id="heroSeam" data-reveal>
        <span class="seam-tag tl">GAME_STUDIO<br>GDSCRIPT</span>
        <span class="seam-tag tr">INTELLIGENCE_LABS<br>TYPESCRIPT</span>
        <span class="seam-tag bl">LAT -6.79° / LON 39.21°</span>
        <span class="seam-tag br">STATUS: BUILDING</span>
        <svg viewBox="0 0 1000 400" preserveAspectRatio="none" aria-hidden="true">
          <rect x="0" y="0" width="1000" height="400" fill="var(--ink)"></rect>
          <polygon id="seamPoly" points="0,0 560,0 440,400 0,400" fill="var(--paper)"></polygon>
          <line id="seamLine" x1="560" y1="0" x2="440" y2="400" stroke="var(--tanzanite)" stroke-width="2"></line>
        </svg>
      </div>
    </div>
  </section>

  <!-- 02 — WHAT IS UTENGA -->
  <section id="ecosystem">
    <div class="wrap">
      <div class="section-head">
        <span class="eyebrow">02 / The ecosystem</span>
        <span class="section-num">WHAT_IS_UTENGA.md</span>
      </div>

      <div class="ecosystem-grid">
        <div class="ecosystem-copy" data-reveal>
          <p>
            Utenga Creative Studios isn't a third thing bolted onto two others —
            it's the name above both. One build philosophy, two active practices,
            both public on GitHub from day one.
          </p>
          <p>
            Right now that's genuinely small: one interactive project taking shape
            in Godot, and one experiment in autonomous agent coordination. No padded
            portfolio, no invented numbers — just what's actually being built,
            in the open, as it happens.
          </p>
        </div>

        <div class="diagram" data-reveal>
          <div class="diagram-node">
            <strong>UTENGA CREATIVE STUDIOS</strong>
            <span>the studio identity</span>
          </div>
          <div class="diagram-line"></div>
          <div class="diagram-split">
            <div class="diagram-node">
              <strong>GAME STUDIO</strong>
              <span>interactive work</span>
            </div>
            <div class="diagram-node">
              <strong>INTELLIGENCE LABS</strong>
              <span>agents &amp; automation</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 04 — TWO WORLDS -->
  <section id="worlds" class="worlds">
    <div class="worlds-grid">
      <div class="world world-game" data-reveal>
        <div>
          <span class="world-tag">Utenga Game Studio</span>
          <h3>Interactive experiences, built from scratch.</h3>
          <p>Games and playable systems, currently taking shape in Godot — the studio's home for anything meant to be played rather than just used.</p>
          <ul class="world-list">
            <li>Godot</li>
            <li>GDScript</li>
            <li>Interaction design</li>
          </ul>
        </div>
        <a class="world-link" href="<?= htmlspecialchars($site['github_game'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
          github.com/Utenga-Game-studio ↗
        </a>
      </div>

      <div class="world world-labs" data-reveal>
        <div>
          <span class="world-tag">Utenga Intelligence Labs</span>
          <h3>Agents, automation, and systems that think.</h3>
          <p>Research-flavored engineering — currently centered on how autonomous agents coordinate, hand off work, and operate as a harness rather than a single script.</p>
          <ul class="world-list">
            <li>Agent systems</li>
            <li>Automation</li>
            <li>TypeScript</li>
          </ul>
        </div>
        <a class="world-link" href="<?= htmlspecialchars($site['github_labs'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
          github.com/Utenga-Intelligence-Labs ↗
        </a>
      </div>
    </div>
  </section>

  <!-- 05 — HOW WE THINK -->
  <section class="philosophy">
    <div class="wrap">
      <span class="eyebrow">05 / How we think</span>
      <ul class="philosophy-list" data-reveal>
        <?php foreach ($philosophy as $p): ?>
          <li><span><?= htmlspecialchars($p['note'], ENT_QUOTES, 'UTF-8') ?></span><?= htmlspecialchars($p['word'], ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- 06 — TECHNOLOGY -->
  <section id="technology">
    <div class="wrap">
      <div class="section-head">
        <span class="eyebrow">06 / Technology</span>
        <span class="section-num">STACK.json</span>
      </div>

      <div class="tech-groups">
        <div data-reveal>
          <div class="tech-group-label">// shipping in current builds</div>
          <div class="tech-row">
            <?php foreach ($tech_current as $t): ?>
              <span class="tech-chip"><?= htmlspecialchars($t, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endforeach; ?>
          </div>
        </div>

        <div data-reveal>
          <div class="tech-group-label">// the builder's wider toolkit</div>
          <div class="tech-row">
            <?php foreach ($tech_toolkit as $t): ?>
              <span class="tech-chip"><?= htmlspecialchars($t, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 07 — THE LAB / EXPERIMENTS (also serves as "the work", kept honest) -->
  <section id="lab">
    <div class="wrap">
      <div class="section-head">
        <span class="eyebrow">07 / The lab</span>
        <span class="section-num">EXPERIMENTS/</span>
      </div>

      <div class="experiments-list">
        <?php foreach ($experiments as $exp): ?>
          <?php require __DIR__ . '/includes/project-card.php'; ?>
        <?php endforeach; ?>
      </div>

      <p class="work-note">
        // there's no flagship product yet — Utenga is early, and everything above
        is real and currently public. as the studio ships, this list grows. nothing
        gets added here that isn't actually built.
      </p>
    </div>
  </section>

  <!-- 08 — ABOUT -->
  <section id="about">
    <div class="wrap">
      <div class="about-grid">
        <span class="eyebrow">08 / About</span>
        <div data-reveal>
          <p>
            Utenga Creative Studios is an independent, founder-led creative
            technology studio based in Tanzania — sitting between game
            development and applied AI, and treating both as the same
            discipline: building systems people can interact with.
          </p>
          <p>
            The studio runs in the open. What you see here is what exists —
            no team page padded with placeholder names, no client logos that
            aren't real. Just two GitHub organizations, actively worked on,
            under one name.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- 09 — CTA -->
  <section id="contact" class="cta">
    <div class="wrap">
      <span class="eyebrow">09 / Contact</span>
      <h2>Got something worth building?</h2>
      <?php if (!empty($site['email'])): ?>
        <a class="cta-big" href="mailto:<?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?>">LET'S BUILD IT <span aria-hidden="true">→</span></a>
      <?php else: ?>
        <a class="cta-big" href="<?= htmlspecialchars($site['twitter'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">LET'S BUILD IT <span aria-hidden="true">→</span></a>
        <p class="cta-sub">Direct email is coming soon — reach out on X for now.</p>
      <?php endif; ?>
    </div>
  </section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
