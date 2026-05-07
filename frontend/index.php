<?php
require __DIR__ . '/../backend/includes/auth.php';

// SEO meta data
$pageTitle = "Skatemandu – Kathmandu on Wheels";
$pageDescription = "Skatemandu – curated skateboards, decks and streetwear for Nepal with NPR pricing and local delivery. Quality skateboarding equipment in Kathmandu.";

include __DIR__ . '/partials/header.php';
?>

<main class="hero">
    <section class="hero-main">
        <div class="hero-kicker">
            <span>NEW • Kathmandu Skate Hub</span>
        </div>
        <h1 class="hero-title" data-i18n="hero.title">Skatemandu – Kathmandu on Wheels</h1>
        <p class="hero-subtitle" data-i18n="hero.subtitle">
            Curated skateboards, decks, trucks and streetwear, delivered across Nepal with NPR pricing and local support.
        </p>
        <div class="hero-cta">
            <a href="<?= $baseUrl ?>/frontend/products.php" class="btn-primary">Shop Featured Decks</a>
            <?php if (!$userId): ?>
            <a href="<?= $baseUrl ?>/admin/login.php" class="btn-secondary">Admin Login</a>
            <?php endif; ?>
        </div>
        <div class="chip-row">
            <span class="chip">Free delivery over <span data-npr="3500"></span></span>
            <span class="chip">Cash on Delivery</span>
            <span class="chip">eSewa • Khalti</span>
        </div>
    </section>
    <section class="hero-orbit">
        <div class="loading">
            <div class="skate">
                <div class="body">
                    <div class="arm back"></div>
                    <div class="arm front"></div>
                    <div class="leg back"></div>
                    <div class="leg front"></div>
                </div>
                <div class="board">
                    <svg viewBox="0 0 34 8" aria-hidden="true" focusable="false">
                        <path d="M0.897306 0.911767C1.22218 0.30263 1.97934 0.072188 2.58848 0.397061L2.91936 0.573532C3.75214 1.01768 4.68144 1.25 5.62525 1.25H28.3752C29.3191 1.25 30.2484 1.01768 31.0811 0.573532L31.412 0.397061C32.0212 0.072188 32.7783 0.30263 33.1032 0.911767C33.4281 1.5209 33.1976 2.27807 32.5885 2.60294L32.2576 2.77941C31.0627 3.41667 29.7294 3.75 28.3752 3.75H27.9692C28.5841 4.09118 29.0002 4.747 29.0002 5.5C29.0002 6.60457 28.1048 7.5 27.0002 7.5C25.8957 7.5 25.0002 6.60457 25.0002 5.5C25.0002 4.747 25.4164 4.09118 26.0312 3.75H7.96925C8.5841 4.09118 9.00025 4.747 9.00025 5.5C9.00025 6.60457 8.10482 7.5 7.00025 7.5C5.89568 7.5 5.00025 6.60457 5.00025 5.5C5.00025 4.747 5.41639 4.09118 6.03124 3.75H5.62525C4.27109 3.75 2.93774 3.41667 1.74289 2.77941L1.41201 2.60294C0.802874 2.27807 0.572432 1.5209 0.897306 0.911767Z" />
                    </svg>
                </div>
                <div class="line top"></div>
                <div class="line bottom"></div>
            </div>
        </div>
        <div class="hero-pill hero-pill--npr">NPR prices • रु</div>
        <div class="hero-pill hero-pill--shipping">Nationwide delivery</div>
    </section>
</main>

<section class="section">
    <div class="section-header">
        <h2 class="section-title">Featured Products</h2>
        <a href="<?= $baseUrl ?>/frontend/products.php" class="pill-soft">View all</a>
    </div>
    <div class="card-grid">
        <article class="card-product" onclick="location.href='<?= $baseUrl ?>/frontend/product-detail.php?id=1'">
            <img src="<?= $baseUrl ?>/assets/img/Thamel Street Deck picture of skateboard.jpg" alt="Street deck" />
            <h3>Thamel Street Deck</h3>
            <div class="card-meta">
                <div class="price-tag" data-npr="5200"></div>
                <span class="pill-soft">8.0"</span>
                <span class="pill-soft">Maple</span>
            </div>
        </article>
        <article class="card-product" onclick="location.href='<?= $baseUrl ?>/frontend/product-detail.php?id=2'">
            <img src="<?= $baseUrl ?>/assets/img/just picture of beginner skate board in theme of nepal.jpg" alt="Beginner setup" />
            <h3>Beginner Complete</h3>
            <div class="card-meta">
                <div class="price-tag" data-npr="7800"></div>
                <span class="pill-soft">Complete • Ready to ride</span>
            </div>
        </article>
        <article class="card-product" onclick="location.href='<?= $baseUrl ?>/frontend/product-detail.php?id=3'">
            <img src="<?= $baseUrl ?>/assets/img/picture of skateboard in theme of patan(1).jpg" alt="Cruiser" />
            <h3>Patan Cruiser</h3>
            <div class="card-meta">
                <div class="price-tag" data-npr="6400"></div>
                <span class="pill-soft">Soft wheels • City</span>
            </div>
        </article>
    </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
