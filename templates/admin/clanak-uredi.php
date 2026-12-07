<?php require __DIR__ . '/layout.php'; ?>

<style>
.editor-toolbar{display:flex;flex-wrap:wrap;gap:2px;padding:6px;border-bottom:1px solid #E4E2DC;background:#F7F6F3}
.editor-toolbar button{width:36px;height:36px;border:0;border-radius:6px;background:transparent;cursor:pointer;font:inherit;font-size:14px;display:flex;align-items:center;justify-content:center;color:#22252B}
.editor-toolbar button:hover{background:#E4E2DC}
.tag-input-wrap{display:flex;flex-wrap:wrap;gap:6px;padding:6px;border:1px solid #D6D3CB;border-radius:8px;min-height:44px;box-sizing:border-box;align-items:center;background:#fff;cursor:text}
.tag-chip{display:inline-flex;align-items:center;gap:2px;padding:2px 2px 2px 10px;background:#F1EFEA;border-radius:6px;font-size:14px}
.tag-chip button{width:24px;height:24px;border:0;background:transparent;cursor:pointer;color:#5A5F6B;font-size:16px;line-height:1;padding:0}
#tag-text{flex:1;min-width:80px;height:30px;border:0;outline:none;font:inherit;font-size:14px;background:transparent}
</style>

<div class="admin-page-header">
  <div>
    <nav style="font-size:14px;color:#5A5F6B;margin-bottom:4px">
      <a href="<?= BASE_URL ?>/admin/clanci" style="color:#5A5F6B">Članci</a> / <?= $isNew ? 'Novi članak' : 'Uređivanje' ?>
    </nav>
    <h1><?= $isNew ? 'Novi članak' : 'Uređivanje članka' ?></h1>
  </div>
  <div style="display:flex;gap:10px">
    <?php if (!$isNew): ?>
      <a class="btn btn-outline" href="<?= BASE_URL ?>/clanak/<?= htmlspecialchars($article['slug'] ?? '') ?>" target="_blank">Pregled</a>
    <?php endif; ?>
    <button type="submit" form="article-form" name="save_status" value="draft" class="btn btn-outline">Sačuvaj kao draft</button>
    <button type="submit" form="article-form" name="save_status" value="published" class="btn btn-accent">Objavi</button>
  </div>
</div>

<?php if (!empty($errors)): ?>
<div class="flash-error">
  <ul style="margin:0;padding-left:20px">
    <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>

<form id="article-form" method="post"
      action="<?= $isNew ? BASE_URL.'/admin/clanci/novo' : BASE_URL.'/admin/clanci/uredi/'.(int)$article['id'] ?>"
      enctype="multipart/form-data"
      style="display:flex;flex-wrap:wrap;gap:20px;align-items:flex-start">
  <input type="hidden" name="csrf_token" value="<?= Auth::generateCsrfToken() ?>">

  <!-- Leva kolona: sadržaj -->
  <div class="card" style="flex:999 1 460px;min-width:0;display:flex;flex-direction:column;gap:18px">

    <div class="form-row">
      <label for="title">Naslov</label>
      <input type="text" id="title" name="title" required
             value="<?= htmlspecialchars($old['title'] ?? $article['title'] ?? '') ?>"
             style="font-family:'Source Serif 4',Georgia,serif;font-size:22px;font-weight:700;height:52px">
    </div>

    <div class="form-row">
      <label for="slug">Slug (URL)</label>
      <div style="display:flex;align-items:center;border:1px solid #D6D3CB;border-radius:8px;overflow:hidden">
        <span style="padding:0 4px 0 14px;font-size:14px;color:#5A5F6B;white-space:nowrap">/clanak/</span>
        <input type="text" id="slug" name="slug" required
               value="<?= htmlspecialchars($old['slug'] ?? $article['slug'] ?? '') ?>"
               style="flex:1;min-width:0;height:46px;border:0;padding:0 14px 0 0;font-size:15px">
      </div>
      <span class="form-hint">Generiše se iz naslova; mora biti jedinstven.</span>
    </div>

    <div class="form-row">
      <label for="excerpt">Kratak opis</label>
      <textarea id="excerpt" name="excerpt" rows="2"><?= htmlspecialchars($old['excerpt'] ?? $article['excerpt'] ?? '') ?></textarea>
    </div>

    <div class="form-row">
      <label for="body">Sadržaj</label>
      <div style="border:1px solid #D6D3CB;border-radius:8px;overflow:hidden">
        <div class="editor-toolbar">
          <button type="button" onclick="wrap('**','**')" title="Podebljano"><strong>B</strong></button>
          <button type="button" onclick="wrap('*','*')" title="Kurziv"><em>I</em></button>
          <button type="button" onclick="insertLine('## ')" title="Podnaslov">H2</button>
          <button type="button" onclick="insertLine('> ')" title="Citat">"</button>
          <button type="button" onclick="wrap('`','`')" title="Kod inline" style="font-family:monospace">&lt;/&gt;</button>
          <button type="button" onclick="insertLine('```\n','```')" title="Blok koda">{ }</button>
        </div>
        <textarea id="body" name="body" rows="18" required
                  style="display:block;width:100%;box-sizing:border-box;padding:16px;border:0;
                         font-family:'Source Serif 4',Georgia,serif;font-size:17px;line-height:1.7;
                         resize:vertical"><?= htmlspecialchars($old['body'] ?? $article['body'] ?? '') ?></textarea>
      </div>
      <span class="form-hint">Podržan Markdown format.</span>
    </div>

  </div>

  <!-- Desna kolona: metapodaci -->
  <div style="flex:1 1 300px;display:flex;flex-direction:column;gap:16px">

    <section class="card">
      <h2 style="font-size:16px;margin-bottom:12px">Kategorija i status</h2>
      <div class="form-row" style="margin-bottom:14px">
        <label for="category_id">Kategorija</label>
        <select id="category_id" name="category_id" required>
          <?php foreach ($allCategories as $cat): ?>
          <option value="<?= (int)$cat['id'] ?>"
            <?= ((int)($old['category_id'] ?? $article['category_id'] ?? 0)) === (int)$cat['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($cat['name']) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-row">
        <label style="font-size:14px;font-weight:600;margin-bottom:4px">Status</label>
        <?php $curStatus = $old['status'] ?? $article['status'] ?? 'draft'; ?>
        <label style="display:flex;align-items:center;gap:10px;min-height:44px;padding:0 12px;
                       border:<?= $curStatus === 'draft' ? '2px solid #B8321A' : '1px solid #E4E2DC' ?>;
                       border-radius:8px;font-size:15px;<?= $curStatus === 'draft' ? 'font-weight:600' : '' ?>;cursor:pointer" id="lbl-draft">
          <input type="radio" name="status" value="draft" <?= $curStatus === 'draft' ? 'checked' : '' ?> onchange="updateStatusLabels()">
          Draft
        </label>
        <label style="display:flex;align-items:center;gap:10px;min-height:44px;padding:0 12px;
                       border:<?= $curStatus === 'published' ? '2px solid #B8321A' : '1px solid #E4E2DC' ?>;
                       border-radius:8px;font-size:15px;<?= $curStatus === 'published' ? 'font-weight:600' : '' ?>;cursor:pointer;margin-top:8px" id="lbl-published">
          <input type="radio" name="status" value="published" <?= $curStatus === 'published' ? 'checked' : '' ?> onchange="updateStatusLabels()">
          Objavljen
        </label>
      </div>
    </section>

    <section class="card">
      <h2 style="font-size:16px;margin-bottom:12px">Tagovi</h2>
      <input type="hidden" id="tags-hidden" name="tags" value="<?= htmlspecialchars(implode(',', array_column($articleTags ?? [], 'name'))) ?>">
      <div class="tag-input-wrap" id="tag-container" onclick="document.getElementById('tag-text').focus()">
        <input type="text" id="tag-text" placeholder="Dodaj tag i pritisni Enter…">
      </div>
      <span class="form-hint" style="margin-top:4px;display:block">Enter ili zarez da dodate tag.</span>
    </section>

    <section class="card">
      <h2 style="font-size:16px;margin-bottom:12px">Naslovna slika</h2>
      <?php $img = $old['image'] ?? $article['image'] ?? ''; ?>
      <?php if ($img): ?>
        <div style="margin-bottom:12px">
          <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($img) ?>"
               alt="Naslovna slika" style="width:100%;border-radius:8px;aspect-ratio:16/9;object-fit:cover">
        </div>
        <label style="display:flex;align-items:center;gap:8px;font-size:14px">
          <input type="checkbox" name="remove_image" value="1"> Ukloni sliku
        </label>
        <div style="margin-top:8px">
      <?php else: ?>
        <div style="aspect-ratio:16/9;border-radius:8px;background:repeating-linear-gradient(135deg,#EFEDE8 0 10px,#E6E3DC 10px 20px);display:flex;align-items:center;justify-content:center;color:#6B6F79;font-size:13px;margin-bottom:12px">
          Nije izabrana slika
        </div>
        <div>
      <?php endif; ?>
        <label for="image" style="flex:1;height:44px;display:flex;align-items:center;justify-content:center;border:1px solid #D6D3CB;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;background:#fff">
          <?= $img ? 'Zameni sliku' : 'Izaberi sliku' ?>
        </label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" style="position:absolute;width:1px;height:1px;opacity:0">
        <span class="form-hint" style="display:block;margin-top:4px">JPG, PNG ili WebP, najviše 2 MB.</span>
      </div>
    </section>

    <?php if (!$isNew): ?>
    <form method="post" action="<?= BASE_URL ?>/admin/clanci/brisi/<?= (int)$article['id'] ?>">
      <input type="hidden" name="csrf_token" value="<?= Auth::generateCsrfToken() ?>">
      <button type="submit" class="btn btn-danger" style="width:100%"
              onclick="return confirm('Trajno obrisati ovaj članak?')">Obriši članak</button>
    </form>
    <?php endif; ?>

  </div>
</form>

<script>
// Slug auto-generacija iz naslova
const titleInput = document.getElementById('title');
const slugInput  = document.getElementById('slug');
let slugManual   = slugInput.value !== '';

titleInput.addEventListener('input', () => {
  if (slugManual) return;
  slugInput.value = titleInput.value
    .toLowerCase()
    .replace(/[čć]/g, 'c').replace(/š/g, 's').replace(/ž/g, 'z').replace(/đ/g, 'dj')
    .replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
});
slugInput.addEventListener('input', () => { slugManual = true; });

// Status radio vizualizacija
function updateStatusLabels() {
  const draft = document.querySelector('[name=status][value=draft]').checked;
  document.getElementById('lbl-draft').style.border    = draft ? '2px solid #B8321A' : '1px solid #E4E2DC';
  document.getElementById('lbl-published').style.border = !draft ? '2px solid #B8321A' : '1px solid #E4E2DC';
  document.getElementById('lbl-draft').style.fontWeight    = draft ? '600' : 'normal';
  document.getElementById('lbl-published').style.fontWeight = !draft ? '600' : 'normal';
}

// Tag chip input
(function() {
  const container = document.getElementById('tag-container');
  const input     = document.getElementById('tag-text');
  const hidden    = document.getElementById('tags-hidden');

  function getTags() { return hidden.value ? hidden.value.split(',').map(t=>t.trim()).filter(Boolean) : []; }
  function setTags(tags) { hidden.value = tags.join(','); renderChips(tags); }

  function renderChips(tags) {
    container.querySelectorAll('.tag-chip').forEach(el => el.remove());
    tags.forEach(tag => {
      const chip = document.createElement('span');
      chip.className = 'tag-chip';
      chip.innerHTML = `${tag}<button type="button" onclick="removeTag('${tag.replace(/'/g,"\\'")}')">×</button>`;
      container.insertBefore(chip, input);
    });
  }

  input.addEventListener('keydown', e => {
    if (e.key === 'Enter' || e.key === ',') {
      e.preventDefault();
      const val = input.value.trim().replace(/,/g, '');
      if (!val) return;
      const tags = getTags();
      if (!tags.map(t=>t.toLowerCase()).includes(val.toLowerCase())) tags.push(val);
      setTags(tags);
      input.value = '';
    }
  });

  window.removeTag = function(tag) { setTags(getTags().filter(t => t !== tag)); };

  renderChips(getTags());
})();

// Toolbar editor helpers
function wrap(before, after) {
  const ta = document.getElementById('body');
  const start = ta.selectionStart, end = ta.selectionEnd;
  const sel = ta.value.substring(start, end) || 'tekst';
  ta.value = ta.value.substring(0, start) + before + sel + after + ta.value.substring(end);
  ta.focus();
  ta.selectionStart = start + before.length;
  ta.selectionEnd   = start + before.length + sel.length;
}
function insertLine(prefix, suffix = '') {
  const ta = document.getElementById('body');
  const start = ta.selectionStart;
  const lineStart = ta.value.lastIndexOf('\n', start - 1) + 1;
  ta.value = ta.value.substring(0, lineStart) + prefix + ta.value.substring(lineStart) + (suffix ? '\n' + suffix : '');
  ta.focus();
}

// Prikaži naziv izabrane slike
document.getElementById('image').addEventListener('change', function() {
  const lbl = this.previousElementSibling;
  lbl.textContent = this.files[0] ? this.files[0].name : (<?= $img ? '"Zameni sliku"' : '"Izaberi sliku"' ?>);
});
</script>

</main></div></body></html>
