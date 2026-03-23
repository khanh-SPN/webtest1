<?php
$this->assign('title', 'Booking');
?>
<main class="cc-page cc-page--simple">
    <div class="cc-simple">
        <h1 class="cc-simple__title">Booking</h1>
        <p class="cc-simple__text">
            Class schedules and online booking will appear here. For now, use the contact email on the home page to arrange a session.
        </p>
        <?= $this->Html->link(
            'Back to home',
            '/',
            ['class' => 'cc-btn cc-btn--primary']
        ) ?>
    </div>
</main>
