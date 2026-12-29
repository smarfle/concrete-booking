<?php

declare(strict_types=1);

namespace Smarfle\Booking;

use Concrete\Core\Page\Page;
use Concrete\Core\View\View;

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * The optional Book now button that stays in a corner of every page.
 */
class FloatingButton
{
    public function __construct(
        private readonly Settings $settings
    ) {
    }

    public function addTo(Page $page): void
    {
        $position = $this->settings->floatingPosition();
        $link = $this->settings->link();
        if (!$position || !$link || $page->isAdminArea() || $page->isSystemPage() || $page->isEditMode()) {
            return;
        }

        ob_start();
        View::element('button', [
            'link' => $link,
            'service' => '',
            'text' => $this->settings->buttonText(),
            'color' => $this->settings->buttonColor(),
            'thankYouUrl' => ThankYouPage::url($this->settings->thankYouPageID()),
            'formTitle' => t('Online booking form'),
            'class' => "smarfle-booking-floating smarfle-booking-{$position}",
        ], 'smarfle_booking');
        $button = (string) ob_get_clean();

        $view = View::getInstance();
        $view->requireAsset('smarfle_booking');
        $view->addFooterItem($button);
    }
}
