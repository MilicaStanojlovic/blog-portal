</main>
<footer class="site-footer">
    <div class="site-footer__inner">
        <span><span class="footer-logo">Hronika.</span> &nbsp;Portal vesti i priča</span>
        <div class="footer-links">
            <a href="<?= BASE_URL ?>/">Početna</a>
            <a href="<?= BASE_URL ?>/pretraga">Pretraga</a>
            <?php if (Auth::isAdmin()): ?>
            <a href="<?= BASE_URL ?>/admin">Admin</a>
            <?php endif; ?>
        </div>
    </div>
</footer>
<script src="<?= BASE_URL ?>/js/main.js"></script>
</body>
</html>
