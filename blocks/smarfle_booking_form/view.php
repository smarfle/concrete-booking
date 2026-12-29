<?php

use Concrete\Core\Page\Page;
use Concrete\Core\View\View;

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * @var Smarfle\Booking\BookingLink|null $link
 * @var string $service
 * @var string $thankYouUrl
 * @var string $formTitle
 */

$page = Page::getCurrentPage();
if ($page && $page->isEditMode()) {
    if ($link) { ?>
        <div class="ccm-edit-mode-disabled-item"><?= t('Smarfle Booking Form. Visitors see the form here.') ?></div>
    <?php } else {
        View::element('setup_note', [], 'smarfle_booking');
    }
} elseif ($link) { ?>
    <div class="smarfle-booking">
        <iframe title="<?= h($formTitle) ?>"
                data-smarfle-booking="<?= h($link->formUrl($service)) ?>"
                <?php if ($thankYouUrl !== '') { ?>data-thank-you="<?= h($thankYouUrl) ?>"<?php } ?>
        ></iframe>
        <noscript><a href="<?= h($link->pageUrl($service)) ?>"><?= t('Book online') ?></a></noscript>
    </div>
<?php }
