<?php

declare(strict_types=1);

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
 */

if (!$settings->link()) {
    View::element('setup_note', [], 'smarfle_booking');
}
View::element('booking_options', [
    'form' => $form,
    'pageSelector' => $pageSelector,
    'services' => $services,
    'service' => $service,
    'thankYouPageID' => $thankYouPageID,
    'formTitle' => $formTitle,
], 'smarfle_booking');
