<?php /** Expects $plan. */ ?>
<article class="card plan <?= (int) $plan['duration_months'] === 3 ? 'featured' : '' ?>">
    <h3><?= e($plan['name']) ?></h3>
    <p class="muted"><?= e($plan['description']) ?></p>
    <p class="price"><?= e(peso($plan['price'])) ?>
        <span>/ <?= (int) $plan['duration_months'] ?> month<?= (int) $plan['duration_months'] > 1 ? 's' : '' ?></span>
    </p>
    <ul class="checks">
        <?php foreach (explode("\n", $plan['features']) as $feature): ?>
            <li><?= e($feature) ?></li>
        <?php endforeach; ?>
    </ul>
    <a class="button" href="/register.php?plan=<?= (int) $plan['id'] ?>">Choose <?= e($plan['name']) ?></a>
</article>
