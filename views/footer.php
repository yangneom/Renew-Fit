</main>
<footer class="site-footer">
    <div class="wrap">
        <p>Renew-Fit · A reconstructed portfolio demonstration. Sample data only.</p>
    </div>
</footer>
<?php foreach ($scripts ?? [] as $script): ?>
<script src="/assets/js/<?= e($script) ?>.js"></script>
<?php endforeach; ?>
</body>
</html>
