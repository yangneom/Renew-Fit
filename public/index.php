<?php
require dirname(__DIR__) . '/src/bootstrap.php';

$title = 'Start fresh';
$styles = ['landing'];
require dirname(__DIR__) . '/views/header.php';
?>
<section class="hero">
    <div class="wrap hero-grid">
        <div>
            <p class="eyebrow">Fitness membership portal</p>
            <h1>Move at your pace. Begin again anytime.</h1>
            <p class="lead">Pick a plan, register online and keep track of your membership in one place.</p>
            <p class="actions">
                <a class="button" href="/register.php">Become a member</a>
                <a class="button ghost" href="#plans">See the plans</a>
            </p>
        </div>
        <div class="pass" aria-hidden="true">
            <span class="pass-brand">Renew-Fit</span>
            <strong>Member pass</strong>
            <span>Your plan, status and renewal date</span>
        </div>
    </div>
</section>

<section class="wrap section" id="plans">
    <h2>Membership plans</h2>
    <p class="muted">Sample prices in Philippine pesos.</p>
    <div class="grid three">
        <?php foreach ($plans->all() as $plan) {
            require dirname(__DIR__) . '/views/plan-card.php';
        } ?>
    </div>
</section>

<section class="wrap section">
    <h2>How joining works</h2>
    <ol class="grid three steps">
        <li class="card"><h3>Register</h3><p>Create your account and choose a plan.</p></li>
        <li class="card"><h3>Visit the desk</h3><p>Staff confirm your details and activate your membership.</p></li>
        <li class="card"><h3>Keep track</h3><p>Sign in to check your status and end date.</p></li>
    </ol>
</section>
<?php require dirname(__DIR__) . '/views/footer.php'; ?>
