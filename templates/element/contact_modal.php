<?php
$this->Form->setTemplates([
    'inputContainer' => '<div class="cc-contact-row">{{content}}</div>',
    'inputContainerError' => '<div class="cc-contact-row cc-contact-row--error">{{content}}{{error}}</div>',
]);
?>
<dialog class="cc-dialog" id="cc-contact-dialog" aria-labelledby="cc-contact-title">
    <div class="cc-dialog__wrap">
        <h2 id="cc-contact-title" class="cc-dialog__script-title">Contact Us</h2>
        <div class="cc-dialog__panel">
            <button type="button" class="cc-dialog__close" aria-label="Close dialog">&times;</button>
            <p class="cc-dialog__kicker">
                Have a question about our classes? Get in touch with us
            </p>
            <?= $this->Form->create(null, [
                'url' => ['controller' => 'Contact', 'action' => 'submit'],
                'id' => 'cc-contact-form',
                'class' => 'cc-contact-form',
            ]) ?>
            <?= $this->Form->control('full_name', [
                'label' => ['text' => 'Full Name:', 'class' => 'cc-contact-label'],
                'class' => 'cc-contact-input',
                'required' => true,
                'autocomplete' => 'name',
            ]) ?>
            <?= $this->Form->control('email', [
                'label' => ['text' => 'Email:', 'class' => 'cc-contact-label'],
                'type' => 'email',
                'class' => 'cc-contact-input',
                'required' => true,
                'autocomplete' => 'email',
            ]) ?>
            <?= $this->Form->control('phone', [
                'label' => ['text' => 'Phone Number:', 'class' => 'cc-contact-label'],
                'type' => 'tel',
                'class' => 'cc-contact-input',
                'required' => true,
                'autocomplete' => 'tel',
            ]) ?>
            <?= $this->Form->control('subject', [
                'label' => ['text' => 'Subject:', 'class' => 'cc-contact-label'],
                'class' => 'cc-contact-input',
                'required' => true,
            ]) ?>
            <?= $this->Form->control('message', [
                'label' => ['text' => 'Message:', 'class' => 'cc-contact-label'],
                'type' => 'textarea',
                'rows' => 6,
                'class' => 'cc-contact-input cc-contact-input--message',
                'required' => true,
            ]) ?>
            <div class="cc-contact-form__actions">
                <?= $this->Form->button('Send', ['type' => 'submit', 'class' => 'cc-contact-send']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</dialog>
