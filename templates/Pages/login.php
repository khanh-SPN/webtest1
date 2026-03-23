<?php
$this->assign('title', 'Login');
?>
<main class="cc-page cc-page--simple">
    <div class="cc-simple">
        <h1 class="cc-simple__title">Login</h1>
        <p class="cc-simple__text">
            Member login will be available once accounts are enabled. Please check back later.
        </p>
        <?= $this->Html->link(
            'Back to home',
            '/',
            ['class' => 'cc-btn cc-btn--primary']
        ) ?>
    </div>
</main>
