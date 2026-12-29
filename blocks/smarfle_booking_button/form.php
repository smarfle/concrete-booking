<?php

use Concrete\Core\View\View;

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * @var Concrete\Core\Form\Service\Form $form
 * @var Concrete\Core\Form\Service\Widget\PageSelector $pageSelector
 * @var Smarfle\Booking\Settings $settings
 * @var array<string, string> $services
 * @var string $service
 * @var int $thankYouPageID
 * @var string $formTitle
 * @var Concrete\Core\Form\Service\Widget\Color $colorPicker
 * @var string $buttonText
 * @var string $buttonColor
 */

if (!$settings->link()) {
    View::element('setup_note', [], 'smarfle_booking');
}
?>
<div class="form-group">
    <?= $form->label('buttonText', t('Button text')) ?>
    <?= $form->text('buttonText', $buttonText, ['maxlength' => 60, 'placeholder' => $settings->buttonText()]) ?>
</div>
<div class="form-group">
    <?= $form->label('ccm-colorpicker-buttonColor', t('Button color')) ?>
    <div><?php $colorPicker->output('buttonColor', $buttonColor, ['preferredFormat' => 'hex']) ?></div>
    <div class="form-text"><?= t('Leave empty to use the color from the settings.') ?></div>
</div>
<?php
View::element('booking_options', [
    'form' => $form,
    'pageSelector' => $pageSelector,
    'services' => $services,
    'service' => $service,
    'thankYouPageID' => $thankYouPageID,
    'formTitle' => $formTitle,
], 'smarfle_booking');
