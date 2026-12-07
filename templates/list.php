<?php require __DIR__ . '/header.php'; ?>

<div class="page-layout">

    <!-- Leva kolona: lista članaka -->
    <section class="article-list-col" aria-label="Najnoviji članci">
        <div class="section-heading">
            <h2><?= htmlspecialchars($pageTitle ?? 'Najnovije') ?></h2>
            <?php if ($totalPages > 1): ?>
                <span>Strana <?= $currentPage ?> od <?= $totalPages ?></span>
            <?php endif; ?>
        </div>

        <?php if (empty($articleList)): ?>
            <p style="color:#5A5F6B;padding:40px 0">Nema članaka.</p>
        <?php else: ?>
            <?php foreach ($articleList as $a): ?>
            <article class="article-card">
                <div class="article-card__img">
                    <?php if ($a['image']): ?>
                        <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($a['image']) ?>"
                             alt="<?= htmlspecialchars($a['title']) ?>">
                    <?php endif; ?>
                </div>
                <div class="article-card__body">
                    <a href="<?= BASE_URL ?>/?kategorija=<?= htmlspecialchars($a['category_slug']) ?>"
                       class="article-category"><?= htmlspecialchars($a['category_name']) ?></a>
                    <h3>
                        <a href="<?= BASE_URL ?>/clanak/<?= htmlspecialchars($a['slug']) ?>">
                            <?= htmlspecialchars($a['title']) ?>
                        </a>
                    </h3>
                    <p><?= htmlspecialchars($a['excerpt']) ?></p>
                    <div class="article-meta">
                        <span class="author"><?= htmlspecialchars($a['author_name']) ?></span>
                        <span><?= date('j. M Y.', strtotime($a['created_at'])) ?></span>
                        <span><?= (int)$a['views'] ?> pregleda</span>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>

            <!-- Paginacija -->
            <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Paginacija">
                <?php if ($currentPage > 1): ?>
                    <a href="?stranica=<?= $currentPage - 1 ?><?= $activeCatSlug ?? '' ?>">← Prethodna</a>
                <?php else: ?>
                    <span class="disabled">← Prethodna</span>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i === $currentPage): ?>
                        <span class="current" aria-current="page"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?stranica=<?= $i ?><?= $activeCatSlug ?? '' ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="?stranica=<?= $currentPage + 1 ?><?= $activeCatSlug ?? '' ?>">Sledeća →</a>
                <?php else: ?>
                    <span class="disabled">Sledeća →</span>
                <?php endif; ?>
            </nav>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <!-- Desna kolona: sidebar -->
    <aside class="sidebar">
        <!-- Kategorije -->
        <div class="sidebar-box">
            <p class="sidebar-title">Kategorije</p>
            <ul class="category-list">
                <?php foreach ($sidebarCategories as $cat): ?>
                <li>
                    <a href="<?= BASE_URL ?>/?kategorija=<?= htmlspecialchars($cat['slug']) ?>">
                        <span><?= htmlspecialchars($cat['name']) ?></span>
                        <span><?= (int)$cat['article_count'] ?></span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Tagovi -->
        <?php if (!empty($popularTags)): ?>
        <div>
            <p class="sidebar-title">Popularni tagovi</p>
            <div class="tag-cloud">
                <?php foreach ($popularTags as $tag): ?>
                    <a href="<?= BASE_URL ?>/pretraga?q=<?= urlencode($tag['name']) ?>"
                       class="tag">#<?= htmlspecialchars($tag['name']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- CTA -->
        <?php if (!Auth::isLoggedIn()): ?>
        <div class="sidebar-cta">
            <h2>Uključite se u razgovor</h2>
            <p>Registrujte se da biste komentarisali članke i pratili diskusije.</p>
            <a href="<?= BASE_URL ?>/registracija" class="btn btn-dark"
               style="align-self:flex-start">Napravi nalog</a>
        </div>
        <?php endif; ?>
    </aside>
</div>

<?php require __DIR__ . '/footer.php'; ?>
