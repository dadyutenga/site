<?php /** @var array $site */ ?>
<footer class="site-footer">
  <div class="wrap">
    <div class="footer-top">
      <div>
        <div class="footer-mark">
          UTENGA CREATIVE STUDIOS
          <span>Tanzania — building in the open.</span>
        </div>
      </div>

      <div class="footer-col">
        <h5>Ecosystem</h5>
        <ul>
          <li><a href="<?= htmlspecialchars($site['github_game'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Utenga Game Studio ↗</a></li>
          <li><a href="<?= htmlspecialchars($site['github_labs'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Utenga Intelligence Labs ↗</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h5>Elsewhere</h5>
        <ul>
          <li>
            <?php if (!empty($site['email'])): ?>
              <a href="mailto:<?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?></a>
            <?php else: ?>
              <span style="opacity:.5;">Email — coming soon</span>
            <?php endif; ?>
          </li>
          <li><a href="<?= htmlspecialchars($site['twitter'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">X / Twitter ↗</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Utenga Creative Studios</span>
      <span>Built with PHP, no framework.</span>
    </div>
  </div>
</footer>

<script src="/main.js" defer></script>
</body>
</html>
