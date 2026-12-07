<?php require __DIR__ . '/layout.php'; ?>

<div class="admin-page-header">
  <div>
    <h1>Članci</h1>
    <p><?= (int)$statsArticles['total'] ?> ukupno · <?= (int)$statsArticles['drafts'] ?> u pripremi</p>
  </div>
  <a class="btn btn-accent" href="<?= BASE_URL ?>/admin/clanci/novo">
    <span aria-hidden="true" style="font-size:20px;line-height:1">+</span> Novi članak
  </a>
</div>

<!-- Filteri -->
<form method="get" style="display:flex;flex-wrap:wrap;gap:12px;align-items:center">
  <input type="search" name="q" value="<?= htmlspecialchars($q ?? '') ?>"
         placeholder="Pretraži po naslovu…"
         style="flex:1 1 240px;height:44px;padding:0 14px;border:1px solid #D6D3CB;border-radius:8px;font-size:15px;background:#fff">
  <select name="status" style="height:44px;padding:0 12px;border:1px solid #D6D3CB;border-radius:8px;font-size:15px;background:#fff">
    <option value="">Svi statusi</option>
    <option value="published" <?= ($statusFilter === 'published') ? 'selected' : '' ?>>Objavljen</option>
    <option value="draft"     <?= ($statusFilter === 'draft')     ? 'selected' : '' ?>>Draft</option>
  </select>
  <select name="kategorija" style="height:44px;padding:0 12px;border:1px solid #D6D3CB;border-radius:8px;font-size:15px;background:#fff">
    <option value="">Sve kategorije</option>
    <?php foreach ($allCategories as $cat): ?>
    <option value="<?= (int)$cat['id'] ?>" <?= ($catFilter == $cat['id']) ? 'selected' : '' ?>>
      <?= htmlspecialchars($cat['name']) ?>
    </option>
    <?php endforeach; ?>
  </select>
  <button type="submit" class="btn btn-dark" style="height:44px">Filtriraj</button>
  <?php if ($q || $statusFilter || $catFilter): ?>
    <a href="<?= BASE_URL ?>/admin/clanci" class="btn btn-outline" style="height:44px">Poništi</a>
  <?php endif; ?>
</form>

<!-- Tabela -->
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Naslov</th>
        <th>Kategorija</th>
        <th>Status</th>
        <th>Autor</th>
        <th>Datum</th>
        <th style="text-align:right">Pregledi</th>
        <th style="text-align:right">Akcije</th>
      </tr>
    </thead>
    <tbody>
    <?php if (empty($articleList)): ?>
      <tr><td colspan="7" style="color:#5A5F6B;text-align:center;padding:32px">Nema članaka.</td></tr>
    <?php else: ?>
    <?php foreach ($articleList as $a): ?>
    <tr>
      <td>
        <a href="<?= BASE_URL ?>/admin/clanci/uredi/<?= (int)$a['id'] ?>" style="font-weight:600">
          <?= htmlspecialchars($a['title']) ?>
        </a>
        <div style="font-size:12px;color:#5A5F6B;margin-top:2px">/<?= htmlspecialchars($a['slug']) ?></div>
      </td>
      <td><?= htmlspecialchars($a['category_name']) ?></td>
      <td>
        <span class="badge <?= $a['status'] === 'published' ? 'badge-green' : 'badge-gray' ?>">
          <?= $a['status'] === 'published' ? 'Objavljen' : 'Draft' ?>
        </span>
      </td>
      <td><?= htmlspecialchars($a['author_name']) ?></td>
      <td style="white-space:nowrap;color:#5A5F6B">
        <?= $a['created_at'] ? date('j. M Y.', strtotime($a['created_at'])) : '—' ?>
      </td>
      <td style="text-align:right;color:#5A5F6B"><?= $a['status'] === 'published' ? number_format((int)$a['views']) : '—' ?></td>
      <td style="text-align:right;white-space:nowrap">
        <a class="btn btn-sm btn-outline" href="<?= BASE_URL ?>/admin/clanci/uredi/<?= (int)$a['id'] ?>">Uredi</a>
        <form method="post" action="<?= BASE_URL ?>/admin/clanci/brisi/<?= (int)$a['id'] ?>" style="display:inline">
          <input type="hidden" name="csrf_token" value="<?= Auth::generateCsrfToken() ?>">
          <button type="submit" class="btn btn-sm btn-danger"
                  onclick="return confirm('Obrisati članak \'<?= addslashes(htmlspecialchars($a['title'])) ?>\'?')">
            Obriši
          </button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
  <?php if ($totalPages > 1): ?>
  <div class="pagination">
    <span>Prikazano <?= ($currentPage-1)*20+1 ?>–<?= min($currentPage*20, $totalCount) ?> od <?= $totalCount ?></span>
    <div class="pagination-links">
      <?php if ($currentPage > 1): ?>
        <a href="?stranica=<?= $currentPage-1 ?>&status=<?= $statusFilter ?>&kategorija=<?= $catFilter ?>&q=<?= urlencode($q ?? '') ?>">← Prethodna</a>
      <?php else: ?>
        <span>← Prethodna</span>
      <?php endif; ?>
      <?php for ($i = 1; $i <= min($totalPages, 10); $i++): ?>
        <?php if ($i === $currentPage): ?>
          <span class="current"><?= $i ?></span>
        <?php else: ?>
          <a href="?stranica=<?= $i ?>&status=<?= $statusFilter ?>&kategorija=<?= $catFilter ?>&q=<?= urlencode($q ?? '') ?>"><?= $i ?></a>
        <?php endif; ?>
      <?php endfor; ?>
      <?php if ($currentPage < $totalPages): ?>
        <a href="?stranica=<?= $currentPage+1 ?>&status=<?= $statusFilter ?>&kategorija=<?= $catFilter ?>&q=<?= urlencode($q ?? '') ?>">Sledeća →</a>
      <?php else: ?>
        <span>Sledeća →</span>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- Kategorije i tagovi -->
<div style="display:flex;flex-wrap:wrap;gap:20px" id="kategorije">

  <section class="card" style="flex:1 1 320px">
    <h2>Kategorije</h2>
    <form method="post" action="<?= BASE_URL ?>/admin/kategorije/novo" style="display:flex;gap:8px;margin-bottom:16px">
      <input type="hidden" name="csrf_token" value="<?= Auth::generateCsrfToken() ?>">
      <input type="text" name="name" placeholder="Nova kategorija" required
             style="flex:1;min-width:0;height:44px;padding:0 12px;border:1px solid #D6D3CB;border-radius:8px;font-size:15px">
      <button type="submit" class="btn btn-dark" style="height:44px;padding:0 16px;font-size:14px">Dodaj</button>
    </form>
    <div style="display:flex;flex-direction:column">
    <?php foreach ($adminCategories as $cat): ?>
    <div style="display:flex;align-items:center;gap:8px;padding:10px 0;border-bottom:1px solid #EFEDE8;font-size:15px" class="cat-row">
      <span class="cat-name" style="flex:1"><?= htmlspecialchars($cat['name']) ?></span>
      <span style="font-size:13px;color:#5A5F6B"><?= (int)$cat['article_count'] ?> čl.</span>
      <button type="button" class="btn btn-sm btn-outline" onclick="toggleRename(this)" style="border:0;background:transparent;color:#4A4F5A;padding:0 8px">Preimenuj</button>
      <form method="post" action="<?= BASE_URL ?>/admin/kategorije/brisi/<?= (int)$cat['id'] ?>">
        <input type="hidden" name="csrf_token" value="<?= Auth::generateCsrfToken() ?>">
        <button type="submit" class="btn btn-sm" style="border:0;background:transparent;color:#A12B16;padding:0 8px"
                onclick="return confirm('Obrisati kategoriju? Nije moguće ako ima članaka.')">Obriši</button>
      </form>
    </div>
    <form method="post" action="<?= BASE_URL ?>/admin/kategorije/preimenuj/<?= (int)$cat['id'] ?>"
          style="display:none;padding:8px 0;gap:8px;align-items:center;flex-wrap:wrap" class="rename-form">
      <input type="hidden" name="csrf_token" value="<?= Auth::generateCsrfToken() ?>">
      <input type="text" name="name" value="<?= htmlspecialchars($cat['name']) ?>" required
             style="flex:1;min-width:120px;height:40px;padding:0 10px;border:1px solid #D6D3CB;border-radius:8px;font-size:14px">
      <button type="submit" class="btn btn-dark" style="height:40px;padding:0 14px;font-size:13px">Sačuvaj</button>
      <button type="button" class="btn btn-outline" style="height:40px;padding:0 10px;font-size:13px" onclick="hideRename(this)">Otkaži</button>
    </form>
    <?php endforeach; ?>
    </div>
  </section>

  <section class="card" style="flex:1 1 320px">
    <h2>Tagovi</h2>
    <form method="post" action="<?= BASE_URL ?>/admin/tagovi/novo" style="display:flex;gap:8px;margin-bottom:16px">
      <input type="hidden" name="csrf_token" value="<?= Auth::generateCsrfToken() ?>">
      <input type="text" name="name" placeholder="Novi tag" required
             style="flex:1;min-width:0;height:44px;padding:0 12px;border:1px solid #D6D3CB;border-radius:8px;font-size:15px">
      <button type="submit" class="btn btn-dark" style="height:44px;padding:0 16px;font-size:14px">Dodaj</button>
    </form>
    <div style="display:flex;flex-wrap:wrap;gap:8px">
    <?php foreach ($allTags as $tag): ?>
      <span style="display:inline-flex;align-items:center;gap:4px;padding:4px 4px 4px 12px;border:1px solid #D6D3CB;border-radius:999px;font-size:14px">
        #<?= htmlspecialchars($tag['name']) ?> <span style="color:#5A5F6B"><?= (int)$tag['article_count'] ?></span>
        <form method="post" action="<?= BASE_URL ?>/admin/tagovi/brisi/<?= (int)$tag['id'] ?>" style="display:inline">
          <input type="hidden" name="csrf_token" value="<?= Auth::generateCsrfToken() ?>">
          <button type="submit" aria-label="Obriši tag <?= htmlspecialchars($tag['name']) ?>"
                  style="width:28px;height:28px;border:0;background:transparent;border-radius:999px;cursor:pointer;color:#5A5F6B;font-size:16px;line-height:1">×</button>
        </form>
      </span>
    <?php endforeach; ?>
    </div>
  </section>

</div>

<script>
function toggleRename(btn) {
  const catRow  = btn.closest('.cat-row');
  const form    = catRow.nextElementSibling;
  const visible = form.style.display === 'flex';
  form.style.display = visible ? 'none' : 'flex';
}
function hideRename(btn) {
  btn.closest('.rename-form').style.display = 'none';
}
</script>

</main></div></body></html>
