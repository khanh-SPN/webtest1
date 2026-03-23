<?php
$this->assign('title', 'Home');
?>
<main class="cc-page">
    <section class="cc-hero" aria-labelledby="cc-hero-heading">
        <div class="cc-hero__inner">
            <h1 id="cc-hero-heading" class="cc-hero__title">
                <span class="cc-hero__title-line">CandleCraft</span>
                <span class="cc-hero__title-line">Academy</span>
            </h1>
            <p class="cc-hero__lead">
                Pottery and knitting workshops for beginners through to experienced makers. Small groups, clear instruction, all materials included.
            </p>
            <button type="button" class="cc-btn cc-btn--primary" data-open-contact>Contact us</button>
        </div>
    </section>

    <section class="cc-section" id="classes" aria-labelledby="cc-offerings-heading">
        <div class="cc-section__inner">
            <header class="cc-section__header">
                <h2 id="cc-offerings-heading" class="cc-section__title">What we offer</h2>
                <p class="cc-section__intro">
                    Choose a single session or combine workshops. Every class is led by an instructor and paced for the group.
                </p>
            </header>
            <div class="cc-card-grid">
                <article class="cc-card">
                    <h3 class="cc-card__title">Beginner pottery</h3>
                    <p class="cc-card__text">
                        Wheel and hand-building fundamentals, glazing basics, and a finished piece to take home.
                    </p>
                    <button type="button" class="cc-btn cc-btn--ghost" data-open-contact>Enquire</button>
                </article>
                <article class="cc-card">
                    <h3 class="cc-card__title">Knitting workshop</h3>
                    <p class="cc-card__text">
                        Cast on, core stitches, and reading a simple pattern. Suitable if you have never picked up needles.
                    </p>
                    <button type="button" class="cc-btn cc-btn--ghost" data-open-contact>Enquire</button>
                </article>
                <article class="cc-card">
                    <h3 class="cc-card__title">Multi-class passes</h3>
                    <p class="cc-card__text">
                        Bundle sessions across pottery and knitting at a reduced rate. Ideal if you want to explore both crafts.
                    </p>
                    <button type="button" class="cc-btn cc-btn--ghost" data-open-contact>Enquire</button>
                </article>
            </div>
        </div>
    </section>

    <footer class="cc-site-footer" id="contact">
        <p class="cc-site-footer__text">
            <?= $this->Html->link(
                'hello@candlecraft.example',
                'mailto:hello@candlecraft.example',
                ['class' => 'cc-site-footer__link']
            ) ?>
        </p>
    </footer>
</main>
