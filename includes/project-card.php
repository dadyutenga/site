<?php
/**
 * Renders one row in the "Lab" (experiments) section.
 * Expects $exp (array) in scope — see includes/data.php for shape.
 */
if (!isset($exp)) {
    return;
}
$accent = $exp['world'] === 'game' ? 'ember' : 'signal';
?>
<article class="experiment" data-reveal>
  <div class="experiment-id"><?= htmlspecialchars($exp['id'], ENT_QUOTES, 'UTF-8') ?></div>
  <div class="experiment-body">
    <h4><?= htmlspecialchars($exp['name'], ENT_QUOTES, 'UTF-8') ?></h4>
    <p><?= htmlspecialchars($exp['description'], ENT_QUOTES, 'UTF-8') ?></p>
    <div class="experiment-meta">
      <span><?= htmlspecialchars($exp['stack'], ENT_QUOTES, 'UTF-8') ?></span>
      <span style="color: var(--<?= $accent ?>);">● <?= htmlspecialchars($exp['status'], ENT_QUOTES, 'UTF-8') ?></span>
    </div>
  </div>
  <a class="experiment-link" href="<?= htmlspecialchars($exp['url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
    View repo ↗
  </a>
</article>
