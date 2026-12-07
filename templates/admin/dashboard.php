<?php require __DIR__ . '/layout.php'; ?>

<div class="admin-page-header">
  <div>
    <h1>Pregled</h1>
    <p>Stanje portala na dan <?= date('j. F Y.') ?></p>
  </div>
  <a class="btn btn-accent" href="<?= BASE_URL ?>/admin/clanci/novo">
    <span aria-hidden="true" style="font-size:20px;line-height:1">+</span> Novi članak
  </a>
</div>

<div class="stat-cards">
  <div class="stat-card">
    <span class="stat-card__label">Članci</span>
    <span class="stat-card__value"><?= (int)$stats['total'] ?></span>
    <span class="stat-card__sub"><?= (int)$stats['published'] ?> objavljena · <?= (int)$stats['drafts'] ?> u pripremi</span>
  </div>
  <div class="stat-card">
    <span class="stat-card__label">Komentari</span>
    <span class="stat-card__value"><?= (int)$stats['comments'] ?></span>
    <span class="stat-card__sub"><?= (int)$stats['comments_week'] ?> u poslednjih 7 dana</span>
  </div>
  <?php if ($stats['hidden_comments'] > 0): ?>
  <div class="stat-card stat-card--alert">
    <span class="stat-card__label">Skriveni komentari</span>
    <span class="stat-card__value"><?= (int)$stats['hidden_comments'] ?></span>
    <a href="<?= BASE_URL ?>/admin/komentari?filter=hidden">Otvori moderaciju →</a>
  </div>
  <?php endif; ?>
  <div class="stat-card">
    <span class="stat-card__label">Registrovani korisnici</span>
    <span class="stat-card__value"><?= (int)$stats['users'] ?></span>
  </div>
</div>

<div style="display:flex;flex-wrap:wrap;gap:20px">

  <section class="card" style="flex:3 1 420px">
    <h2>Najčitaniji članci</h2>
    <div style="display:flex;flex-direction:column;gap:14px">
    <?php $maxViews = $topArticles[0]['views'] ?? 1; ?>
    <?php foreach ($topArticles as $a): ?>
      <div style="display:flex;flex-direction:column;gap:6px">
        <div style="display:flex;justify-content:space-between;gap:12px;font-size:14px">
          <a href="<?= BASE_URL ?>/clanak/<?= htmlspecialchars($a['slug']) ?>" style="font-weight:500">
            <?= htmlspecialchars($a['title']) ?>
          </a>
          <span style="color:#5A5F6B;white-space:nowrap"><?= number_format((int)$a['views']) ?></span>
        </div>
        <div style="height:8px;border-radius:4px;background:#F1EFEA">
          <div style="width:<?= $maxViews > 0 ? round($a['views']/$maxViews*100) : 0 ?>%;height:100%;border-radius:4px;background:#B8321A"></div>
        </div>
      </div>
    <?php endforeach; ?>
    </div>
  </section>

  <section class="card" style="flex:2 1 300px;display:flex;flex-direction:column;gap:4px">
    <h2 style="margin-bottom:8px">Najnoviji komentari</h2>
    <?php foreach ($recentComments as $c): ?>
    <div style="padding:12px 0;border-bottom:1px solid #EFEDE8;display:flex;flex-direction:column;gap:4px">
      <span style="font-size:14px">
        <strong><?= htmlspecialchars($c['author_name']) ?></strong>
        <span style="color:#5A5F6B"> na </span>
        <a href="<?= BASE_URL ?>/clanak/<?= htmlspecialchars($c['article_slug']) ?>" style="font-weight:500">
          <?= htmlspecialchars(mb_strimwidth($c['article_title'], 0, 40, '…')) ?>
        </a>
      </span>
      <span style="font-size:14px;color:#4A4F5A"><?= htmlspecialchars(mb_strimwidth($c['body'], 0, 80, '…')) ?></span>
    </div>
    <?php endforeach; ?>
    <a href="<?= BASE_URL ?>/admin/komentari" style="margin-top:8px;font-size:14px;font-weight:600;color:#B8321A">Svi komentari →</a>
  </section>

</div>

</main></div></body></html>
