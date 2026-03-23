<?php
$cakeDescription = 'CandleCraft Academy';
$navPage = $page ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="CandleCraft Academy — discover creative pottery and knitting classes.">
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chonburi&family=Dancing+Script:wght@500;600&family=Montserrat:wght@500;600;700&display=swap" rel="stylesheet">
    <?= $this->Html->css(['normalize.min', 'landing']) ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body class="landing-body">
    <nav class="cc-nav" aria-label="Primary navigation">
        <div class="cc-nav__inner">
            <div class="cc-nav__group">
                <?= $this->Html->link(
                    'Home',
                    '/',
                    ['class' => 'cc-nav__link' . ($navPage === 'home' ? ' cc-nav__link--active' : '')]
                ) ?>
                <?= $this->Html->link(
                    'About',
                    '/pages/about',
                    ['class' => 'cc-nav__link' . ($navPage === 'about' ? ' cc-nav__link--active' : '')]
                ) ?>
                <?= $this->Html->link(
                    'Booking',
                    '/pages/booking',
                    ['class' => 'cc-nav__link' . ($navPage === 'booking' ? ' cc-nav__link--active' : '')]
                ) ?>
            </div>
            <?= $this->Html->link(
                'Login',
                '/pages/login',
                ['class' => 'cc-nav__link cc-nav__link--login' . ($navPage === 'login' ? ' cc-nav__link--active' : '')]
            ) ?>
        </div>
    </nav>
    <?= $this->Flash->render() ?>
    <?= $this->fetch('content') ?>
    <?= $this->element('contact_modal') ?>
    <script>
    (function () {
        var dialog = document.getElementById('cc-contact-dialog');
        if (!dialog) {
            return;
        }
        document.querySelectorAll('[data-open-contact]').forEach(function (el) {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                if (dialog.showModal) {
                    dialog.showModal();
                }
            });
        });
        var closeBtn = dialog.querySelector('.cc-dialog__close');
        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                dialog.close();
            });
        }
        dialog.addEventListener('click', function (e) {
            if (e.target === dialog) {
                dialog.close();
            }
        });
    })();
    </script>
</body>
</html>
