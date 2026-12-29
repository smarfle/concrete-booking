<?php

declare(strict_types=1);

use Concrete\Core\Page\Page;
use Concrete\Core\View\View;

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * @var Smarfle\Booking\BookingLink|null $link
 * @var string $service
 * @var string $text
 * @var string $color
 * @var string $thankYouUrl
 * @var string $formTitle
 */

$page = Page::getCurrentPage();
if ($link) {
    View::element('button', [
        'link' => $link,
        'service' => $service,
        'text' => $text,
        'color' => $color,
        'thankYouUrl' => $thankYouUrl,
        'formTitle' => $formTitle,
        'class' => '',
    ], 'smarfle_booking');
} elseif ($page && $page->isEditMode()) {
    View::element('setup_note', [], 'smarfle_booking');
}
