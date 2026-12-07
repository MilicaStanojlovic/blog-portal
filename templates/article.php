<?php
require __DIR__ . '/header.php';

// Inicijali autora
$nameParts = explode(' ', trim($article['author_name']));
$authorInitials = mb_strtoupper(
    mb_substr($nameParts[0], 0, 1) .
    (isset($nameParts[1]) ? mb_substr($nameParts[1], 0, 1) : mb_substr($nameParts[0], 1, 1))
);
?>

<article class="article-single">
    <nav class="article-breadcrumb" aria-label="Putanja">
        <a href="<?= BASE_URL ?>/">Početna</a> /
        <a href="<?= BASE_URL ?>/?kategorija=<?= htmlspecialchars($article['category_slug']) ?>">
            <?= htmlspecialchars($article['category_name']) ?>
        </a>
    </nav>

    <a href="<?= BASE_URL ?>/?kategorija=<?= htmlspecialchars($article['category_slug']) ?>"
       class="article-category"><?= htmlspecialchars($article['category_name']) ?></a>

    <h1><?= htmlspecialchars($article['title']) ?></h1>

    <?php if ($article['excerpt']): ?>
    <p class="article-lead"><?= htmlspecialchars($article['excerpt']) ?></p>
    <?php endif; ?>

    <div class="article-byline">
        <div class="author-block">
            <span class="author-initials" aria-hidden="true"><?= $authorInitials ?></span>
            <span>
                <strong style="display:block;font-size:15px;color:#16181D">
                    <?= htmlspecialchars($article['author_name']) ?>
                </strong>
                <?= date('j. F Y.', strtotime($article['created_at'])) ?>
            </span>
        </div>
        <div class="byline-stats">
            <span class="byline-stat">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                <?= (int)$article['views'] ?> pregleda
            </span>
            <span class="byline-stat">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>
                <?= count($commentList) ?> komentara
            </span>
        </div>
    </div>

    <div class="article-cover">
        <?php if ($article['image']): ?>
            <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($article['image']) ?>"
                 alt="<?= htmlspecialchars($article['title']) ?>">
        <?php endif; ?>
    </div>

    <div class="article-body">
        <?= $article['body'] ?>
    </div>

    <!-- Tagovi -->
    <?php if (!empty($articleTags)): ?>
    <div class="article-tags">
        <?php foreach ($articleTags as $tag): ?>
            <a href="<?= BASE_URL ?>/pretraga?q=<?= urlencode($tag['name']) ?>"
               class="tag">#<?= htmlspecialchars($tag['name']) ?></a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Komentari -->
    <section id="komentari" class="comments" aria-label="Komentari">
        <h2>Komentari <span>(<?= count($commentList) ?>)</span></h2>

        <?php if (Auth::isLoggedIn()): ?>
        <form method="post" action="<?= BASE_URL ?>/komentar/dodaj" class="comment-form">
            <input type="hidden" name="csrf_token" value="<?= Auth::generateCsrfToken() ?>">
            <input type="hidden" name="article_id" value="<?= (int)$article['id'] ?>">
            <label for="kom">Komentarišete kao <?= htmlspecialchars($_SESSION['user_name']) ?></label>
            <textarea id="kom" name="body" rows="4" required
                      placeholder="Napišite komentar…"></textarea>
            <div class="comment-form__footer">
                <span>Budite ljubazni. Komentari koji krše pravila biće uklonjeni.</span>
                <button type="submit" class="comment-submit">Objavi komentar</button>
            </div>
        </form>
        <?php else: ?>
        <div class="comment-login-cta">
            <a href="<?= BASE_URL ?>/prijava">Prijavite se</a>
            ili
            <a href="<?= BASE_URL ?>/registracija">registrujte se</a>
            da biste komentarisali.
        </div>
        <?php endif; ?>

        <?php if (!empty($commentList)): ?>
        <div class="comment-list">
            <?php foreach ($commentList as $c): ?>
            <?php
                $cParts = explode(' ', trim($c['author_name']));
                $cInitials = mb_strtoupper(
                    mb_substr($cParts[0], 0, 1) .
                    (isset($cParts[1]) ? mb_substr($cParts[1], 0, 1) : mb_substr($cParts[0], 1, 1))
                );
                $ago = time() - strtotime($c['created_at']);
                if ($ago < 3600) $timeStr = floor($ago/60) . ' min';
                elseif ($ago < 86400) $timeStr = floor($ago/3600) . ' h';
                else $timeStr = date('j. M Y.', strtotime($c['created_at']));
            ?>
            <div class="comment">
                <span class="comment-avatar" aria-hidden="true"><?= $cInitials ?></span>
                <div class="comment-body">
                    <div class="comment-header">
                        <span class="comment-author"><?= htmlspecialchars($c['author_name']) ?></span>
                        <span class="comment-time"><?= $timeStr ?></span>

                        <?php if (Auth::isLoggedIn() && Auth::currentUserId() === (int)$c['user_id']): ?>
                        <form method="post" action="<?= BASE_URL ?>/komentar/brisi" style="margin-left:auto">
                            <input type="hidden" name="csrf_token" value="<?= Auth::generateCsrfToken() ?>">
                            <input type="hidden" name="comment_id" value="<?= (int)$c['id'] ?>">
                            <button type="submit" class="comment-delete">Obriši</button>
                        </form>
                        <?php endif; ?>
                    </div>
                    <p><?= htmlspecialchars($c['body']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>
</article>

<?php require __DIR__ . '/footer.php'; ?>
