<?php require __DIR__ . '/layout.php'; ?>

<div class="admin-page-header">
  <div>
    <h1>Moderacija komentara</h1>
    <p>Skriveni komentari ostaju u bazi, ali ih posetioci ne vide.</p>
  </div>
</div>

<div style="display:flex;flex-wrap:wrap;align-items:center;gap:12px">
  <div role="tablist" style="display:flex;flex-wrap:wrap;padding:4px;background:#EBE9E3;border-radius:10px;gap:2px">
    <?php
    $tabs = [''=>'Svi', 'visible'=>'Vidljivi', 'hidden'=>'Skriveni'];
    foreach ($tabs as $val => $label):
      $active = ($filter === $val);
      $count  = $tabCounts[$val];
    ?>
    <a href="?filter=<?= $val ?>"
       role="tab" aria-selected="<?= $active ? 'true' : 'false' ?>"
       style="height:40px;padding:0 14px;border-radius:8px;font-size:14px;font-weight:<?= $active ? '600' : '500' ?>;
              background:<?= $active ? '#fff' : 'transparent' ?>;
              box-shadow:<?= $active ? '0 1px 2px rgba(22,24,29,.12)' : 'none' ?>;
              color:<?= $active ? '#16181D' : '#4A4F5A' ?>">
      <?= $label ?> <span style="color:<?= $active ? '#B8321A' : '#5A5F6B' ?>"><?= $count ?></span>
    </a>
    <?php endforeach; ?>
  </div>
</div>

<?php if (empty($commentList)): ?>
  <p style="color:#5A5F6B;padding:40px 0">Nema komentara.</p>
<?php else: ?>
<div style="display:flex;flex-direction:column;gap:12px">
  <?php foreach ($commentList as $c):
    $hidden = (bool)$c['is_hidden'];
    $ago = time() - strtotime($c['created_at']);
    if ($ago < 3600) $timeStr = floor($ago/60) . ' min';
    elseif ($ago < 86400) $timeStr = floor($ago/3600) . ' h';
    else $timeStr = date('j. M Y.', strtotime($c['created_at']));
  ?>
  <div style="background:#<?= $hidden ? 'FBFAF8' : 'FFFFFF' ?>;
              border:<?= $hidden ? '1px dashed #D6D3CB' : '1px solid #E4E2DC' ?>;
              border-radius:12px;padding:20px;display:flex;flex-direction:column;gap:8px">

    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px 12px;font-size:14px">
      <strong><?= htmlspecialchars($c['author_name']) ?></strong>
      <span style="color:#5A5F6B">na</span>
      <a href="<?= BASE_URL ?>/clanak/<?= htmlspecialchars($c['article_slug']) ?>" style="font-weight:500">
        <?= htmlspecialchars(mb_strimwidth($c['article_title'], 0, 60, '…')) ?>
      </a>
      <span style="color:#5A5F6B"><?= $timeStr ?></span>
      <?php if ($hidden): ?>
        <span class="badge badge-gray">Skriven</span>
      <?php endif; ?>
    </div>

    <p style="margin:0;font-size:15px;line-height:1.55;color:<?= $hidden ? '#5A5F6B' : '#22252B' ?>">
      <?= htmlspecialchars($c['body']) ?>
    </p>

    <div style="display:flex;flex-wrap:wrap;gap:8px">
      <?php if ($hidden): ?>
        <form method="post" action="<?= BASE_URL ?>/admin/komentari/prikazi/<?= (int)$c['id'] ?>">
          <input type="hidden" name="csrf_token" value="<?= Auth::generateCsrfToken() ?>">
          <button type="submit" class="btn btn-sm btn-outline">Ponovo prikaži</button>
        </form>
      <?php else: ?>
        <form method="post" action="<?= BASE_URL ?>/admin/komentari/sakrij/<?= (int)$c['id'] ?>">
          <input type="hidden" name="csrf_token" value="<?= Auth::generateCsrfToken() ?>">
          <button type="submit" class="btn btn-sm btn-outline">Sakrij</button>
        </form>
      <?php endif; ?>
      <form method="post" action="<?= BASE_URL ?>/admin/komentari/brisi/<?= (int)$c['id'] ?>">
        <input type="hidden" name="csrf_token" value="<?= Auth::generateCsrfToken() ?>">
        <button type="submit" class="btn btn-sm btn-danger">Obriši</button>
      </form>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Paginacija -->
<?php if ($totalPages > 1): ?>
<div class="pagination">
  <span>Prikazano <?= ($currentPage-1)*$perPage+1 ?>–<?= min($currentPage*$perPage, $totalCount) ?> od <?= $totalCount ?></span>
  <div class="pagination-links">
    <?php if ($currentPage > 1): ?>
      <a href="?filter=<?= $filter ?>&stranica=<?= $currentPage-1 ?>">← Prethodna</a>
    <?php else: ?>
      <span>← Prethodna</span>
    <?php endif; ?>
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
      <?php if ($i === $currentPage): ?>
        <span class="current"><?= $i ?></span>
      <?php else: ?>
        <a href="?filter=<?= $filter ?>&stranica=<?= $i ?>"><?= $i ?></a>
      <?php endif; ?>
    <?php endfor; ?>
    <?php if ($currentPage < $totalPages): ?>
      <a href="?filter=<?= $filter ?>&stranica=<?= $currentPage+1 ?>">Sledeća →</a>
    <?php else: ?>
      <span>Sledeća →</span>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<?php endif; ?>

</main></div></body></html>
