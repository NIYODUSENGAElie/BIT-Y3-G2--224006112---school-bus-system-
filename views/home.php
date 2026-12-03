
<?php
$pageTitle = 'Welcome';
// require VIEW_PATH . '/layouts/header.php';
?>

<main class="landing-page">

    <!-- HERO SECTION -->
    <section class="landing-hero">

        <!-- LEFT CONTENT -->
        <div class="hero-content">

            <p class="hero-label">WELCOME TO SCHOOL BUS SYSTEM </p>

            <h1>
                School Bus Tracking
                <span> <i>& Booking System</i></span>
            </h1>

            <p class="hero-description">
                Book your seat, manage routes, and stay informed
                about your bus journey with a simple and reliable
                transportation platform.
            </p>

            <div class="hero-buttons">

                <?php if (Auth::check()): ?>

                    <a href="<?= url(Auth::homeFor(Auth::role())) ?>"
                       class="hero-btn hero-btn-primary">
                        Go to Dashboard →
                    </a>

                <?php else: ?>

                    <a href="<?= url('register') ?>"
                       class="hero-btn hero-btn-primary">
                        Get Started →
                    </a>

                    <a href="<?= url('login') ?>"
                       class="hero-btn hero-btn-outline">
                        Log In
                    </a>

                <?php endif; ?>

            </div>

            <p class="hero-note">
                Simple Booking. Smart Transportation.
            </p>

        </div>


        <!-- RIGHT CONTENT: WATCH DEMO -->
        <div class="demo-content">

            <a href="#demo-section" class="demo-card">

                <div class="demo-screen">

                    <div class="demo-top">
                        <span>School bus system</span>
                        <span class="demo-status">SYSTEM PREVIEW</span>
                    </div>

                    <div class="demo-icon">
                        <span>▶</span>
                    </div>

                    <h3>Watch Demo</h3>

                    <p>
                        Discover how our school bus system works.
                    </p>

                    <span class="demo-link">
                        Watch how it works →
                    </span>

                </div>

            </a>

        </div>

    </section>


    <!-- BOTTOM BANNER -->
    <section class="landing-banner">

        <div>
            <p class="banner-small">SCHOOL BUS MANAGEMENT PLATFORM</p>

            <h2>Smarter Transport. A Better Campus.</h2>

            <p>
                Making school transportation easier and more organized.
            </p>
        </div>

        <?php if (!Auth::check()): ?>

            <a href="<?= url('register') ?>" class="banner-btn">
                Create Your Account →
            </a>

        <?php else: ?>

            <a href="<?= url(Auth::homeFor(Auth::role())) ?>"
               class="banner-btn">
                Open Dashboard →
            </a>

        <?php endif; ?>

    </section>


    <!-- DEMO PLACEHOLDER -->
    <section id="demo-section" class="demo-section">

        <h2>See How the System Works</h2>

        <p>
            Our system demonstration video will be available here.
        </p>

        <!-- Add your actual demo video when it is ready. -->

    </section>

</main>


