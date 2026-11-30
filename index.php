<?php
$pageTitle = 'Public services, made simpler';
require __DIR__ . '/includes/header.php';
?>
<section class="hero-shell">
  <div class="hero-copy">
    <span class="eyebrow"><i></i> YOUR JOURNEY STARTS HERE</span>
    <h1>Better journeys.<br><em>Stronger connections.</em></h1>
    <p>One trusted place to connect with transport services across Sierra Leone. Get started online and manage your account wherever you are.</p>
    <div class="actions">
      <?php if (is_logged_in()): ?>
        <a href="dashboard.php" class="btn btn-primary btn-lg">Open my dashboard <span aria-hidden="true">↗</span></a>
      <?php else: ?>
        <a href="signup.php" class="btn btn-primary btn-lg">Get started <span aria-hidden="true">↗</span></a>
        <a href="login.php" class="btn btn-quiet btn-lg">Sign in</a>
      <?php endif; ?>
    </div>
    <div class="hero-note"><span class="avatar-stack"><b>F</b><b>K</b><b>B</b></span><span>Built for people in <strong>all 16 districts</strong></span></div>
  </div>
  <div class="hero-art" aria-label="Illustration of Sierra Leone's connected roads">
    <div class="art-glow"></div><div class="map-label label-freetown">FREETOWN <i></i></div><div class="map-label label-bo"><i></i> BO</div><div class="map-label label-kono"><i></i> KONO</div>
    <svg class="route-map" viewBox="0 0 520 500" fill="none" aria-hidden="true"><path d="M74 402C137 351 104 283 195 259S276 215 255 163 298 87 361 66M195 259c70 18 102 69 170 48s88-65 104-113M195 259c-13 85 47 117 47 192M255 163c59 3 76 39 113 75" stroke="url(#route)" stroke-width="3" stroke-linecap="round" stroke-dasharray="2 9"/><path d="M74 402C137 351 104 283 195 259S276 215 255 163 298 87 361 66" stroke="#e7bd50" stroke-width="1.5" opacity=".8"/><circle cx="74" cy="402" r="8" fill="#f8cc57"/><circle cx="195" cy="259" r="6" fill="#fff"/><circle cx="255" cy="163" r="6" fill="#fff"/><circle cx="361" cy="66" r="8" fill="#f8cc57"/><circle cx="365" cy="307" r="7" fill="#fff"/><circle cx="242" cy="451" r="5" fill="#fff"/><defs><linearGradient id="route" x1="74" y1="402" x2="469" y2="83" gradientUnits="userSpaceOnUse"><stop stop-color="#f8cc57"/><stop offset="1" stop-color="#fff"/></linearGradient></defs></svg>
    <div class="art-stamp"><span>16</span><small>DISTRICTS<br>CONNECTED</small></div>
    <div class="art-caption"><span class="caption-icon">✳</span><span><strong>Every district.</strong><br>One connected service.</span></div>
  </div>
</section>

<section class="trust-strip"><span>DESIGNED FOR SIERRA LEONE</span><b>01 <small>One simple account</small></b><b>16 <small>Districts represented</small></b><b>24/7 <small>Access when you need it</small></b></section>

<section class="section-block" id="services">
  <div class="section-heading"><div><span class="eyebrow dark">HOW WE CAN HELP</span><h2>Services that move<br>with you.</h2></div><p>Start with the essentials, all from one convenient and secure account.</p></div>
  <div class="service-grid">
    <article class="service-card service-feature"><span class="service-icon">↗</span><span class="service-number">01 / YOUR ACCOUNT</span><h3>Your personal<br>service hub.</h3><p>Create an account and keep your contact details and district information together in one secure place.</p><a href="<?= is_logged_in() ? 'dashboard.php' : 'signup.php' ?>">Explore your dashboard <span>→</span></a><div class="card-orbit orbit-one"></div><div class="card-orbit orbit-two"></div></article>
    <article class="service-card"><span class="service-icon pale">◎</span><span class="service-number">02 / STAY IN CONTROL</span><h3>Manage your<br>profile with ease.</h3><p>Review the information linked to your account any time you sign in.</p><a href="<?= is_logged_in() ? 'dashboard.php' : 'login.php' ?>">View account access <span>→</span></a></article>
    <article class="service-card"><span class="service-icon pale">⌁</span><span class="service-number">03 / HERE FOR YOU</span><h3>Made for every<br>community.</h3><p>Choose your district during registration and get an experience designed for Sierra Leone.</p><a href="signup.php">Join the portal <span>→</span></a></article>
  </div>
</section>

<section class="journey-band"><div class="journey-mark">S</div><div><span class="eyebrow">SIMPLE BY DESIGN</span><h2>From sign up to signed in<br>in just a few steps.</h2></div><ol><li><b>01</b><span>Create your free account</span></li><li><b>02</b><span>Sign in securely</span></li><li><b>03</b><span>Access your personal hub</span></li></ol></section>

<section class="closing-cta"><div><span class="eyebrow dark">READY WHEN YOU ARE</span><h2>Your next step starts here.</h2></div><a href="<?= is_logged_in() ? 'dashboard.php' : 'signup.php' ?>" class="btn btn-primary btn-lg"><?= is_logged_in() ? 'Go to dashboard' : 'Create your account' ?> <span>↗</span></a></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
