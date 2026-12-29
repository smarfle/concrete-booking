<?php

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * @var Concrete\Package\SmarfleBooking\Controller\SinglePage\Dashboard\System\SmarfleBooking $controller
 * @var Concrete\Core\Form\Service\Form $form
 * @var Concrete\Core\Form\Service\Widget\Color $colorPicker
 * @var Concrete\Core\Form\Service\Widget\PageSelector $pageSelector
 * @var Concrete\Core\Validation\CSRF\Token $token
 * @var Smarfle\Booking\BookingPage|null $bookingPage
 * @var string $bookingLink
 * @var int $thankYouPageID
 * @var string $buttonText
 * @var string $buttonColor
 * @var string $floatingButton
 */
?>
<form method="post" action="<?= $controller->action('save') ?>">
    <?php $token->output('save_smarfle_booking') ?>

    <fieldset>
        <legend><?= t('Booking form') ?></legend>
        <div class="form-group">
            <?= $form->label('bookingLink', t('Booking link')) ?>
            <?= $form->text('bookingLink', $bookingLink, ['placeholder' => 'https://www.smarfle.com/p/your-business/book', 'spellcheck' => 'false']) ?>
            <div class="form-text"><?= t('In Smarfle, open the booking settings and copy your public booking link.') ?></div>
        </div>
        <?php if ($bookingPage && $bookingPage->takesBookings) { ?>
            <div class="alert alert-success"><?= t('Connected to %s. Add the Smarfle Booking Form or Smarfle Book Now Button block to any page.', h($bookingPage->businessName)) ?></div>
        <?php } elseif ($bookingPage && $bookingPage->businessName !== '') { ?>
            <div class="alert alert-warning"><?= t('Online booking is off for %s. Turn it on in Smarfle, in the booking settings.', h($bookingPage->businessName)) ?></div>
        <?php } elseif ($bookingPage && $bookingPage->isMissing()) { ?>
            <div class="alert alert-danger"><?= t('Smarfle does not know this booking link. Copy it again from Smarfle.') ?></div>
        <?php } ?>
        <div class="form-group">
            <?= $form->label('thankYouPageID', t('Thank-you page')) ?>
            <?= $pageSelector->selectPage('thankYouPageID', $thankYouPageID) ?>
            <div class="form-text"><?= t('Opens after a booking. Leave empty to show the confirmation inside the form.') ?></div>
        </div>
    </fieldset>

    <fieldset>
        <legend><?= t('Button') ?></legend>
        <div class="form-group">
            <?= $form->label('buttonText', t('Button text')) ?>
            <?= $form->text('buttonText', $buttonText, ['maxlength' => 60]) ?>
        </div>
        <div class="form-group">
            <?= $form->label('ccm-colorpicker-buttonColor', t('Button color')) ?>
            <div><?php $colorPicker->output('buttonColor', $buttonColor, ['preferredFormat' => 'hex', 'appendTo' => 'body']) ?></div>
        </div>
        <div class="form-group">
            <?= $form->label('floatingButton', t('Floating button on every page')) ?>
            <?= $form->select('floatingButton', ['' => t('Off'), 'right' => t('Bottom right corner'), 'left' => t('Bottom left corner')], $floatingButton) ?>
            <div class="form-text"><?= t('It hides on pages that show the booking form.') ?></div>
        </div>
    </fieldset>

    <div class="ccm-dashboard-form-actions-wrapper">
        <div class="ccm-dashboard-form-actions">
            <button type="submit" class="btn btn-primary float-end"><?= t('Save') ?></button>
        </div>
    </div>
</form>
