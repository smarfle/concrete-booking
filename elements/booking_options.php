<?php

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * @var Concrete\Core\Form\Service\Form $form
 * @var Concrete\Core\Form\Service\Widget\PageSelector $pageSelector
 * @var array<string, string> $services
 * @var string $service
 * @var int $thankYouPageID
 * @var string $formTitle
 */
?>
<div class="form-group">
    <?= $form->label('service', t('Start with')) ?>
    <?= $form->select('service', $services, $service) ?>
    <div class="form-text"><?= t('Pick a service for a page about that service.') ?></div>
</div>
<div class="form-group">
    <?= $form->label('thankYouPageID', t('Thank-you page')) ?>
    <?= $pageSelector->selectPage('thankYouPageID', $thankYouPageID) ?>
    <div class="form-text"><?= t('Opens after a booking. Leave empty to use the one from the settings.') ?></div>
</div>
<div class="form-group">
    <?= $form->label('formTitle', t('Title for screen readers')) ?>
    <?= $form->text('formTitle', $formTitle, ['maxlength' => 255, 'placeholder' => t('Online booking form')]) ?>
</div>
