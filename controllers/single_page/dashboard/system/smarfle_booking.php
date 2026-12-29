<?php

declare(strict_types=1);

namespace Concrete\Package\SmarfleBooking\Controller\SinglePage\Dashboard\System;

use Concrete\Core\Cache\Command\ClearCacheCommand;
use Concrete\Core\Page\Controller\DashboardSitePageController;
use Smarfle\Booking\BookingLink;
use Smarfle\Booking\Client;
use Smarfle\Booking\Color;
use Smarfle\Booking\Settings;
use Smarfle\Booking\ThankYouPage;

defined('C5_EXECUTE') or die('Access Denied.');

class SmarfleBooking extends DashboardSitePageController
{
    public function view()
    {
        $settings = $this->settings();
        $link = $settings->link();

        $this->set('bookingLink', $link ? $link->shortUrl() : '');
        $this->set('bookingPage', $link && !$this->error->has() ? $this->app->make(Client::class)->bookingPage($link) : null);
        $this->set('thankYouPageID', $settings->thankYouPageID());
        $this->set('buttonText', $settings->buttonText());
        $this->set('buttonColor', $settings->buttonColor());
        $this->set('floatingButton', $settings->floatingPosition());
        $this->set('pageSelector', $this->app->make('helper/form/page_selector'));
        $this->set('colorPicker', $this->app->make('helper/form/color'));
    }

    public function save()
    {
        if (!$this->token->validate('save_smarfle_booking')) {
            $this->error->add($this->token->getErrorMessage());
        }

        $post = $this->request->request;
        $typedLink = trim((string) $post->get('bookingLink'));
        $link = BookingLink::parse($typedLink);
        $thankYouPageID = (int) $post->get('thankYouPageID');
        $buttonText = trim((string) $post->get('buttonText'));
        $typedColor = trim((string) $post->get('buttonColor'));
        $color = $typedColor === '' ? Color::DEFAULT : Color::parse($typedColor);
        $floatingButton = (string) $post->get('floatingButton');

        if ($typedLink !== '' && !$link) {
            $this->error->add(t('This is not a Smarfle booking link. It looks like %s.', 'https://www.smarfle.com/p/your-business/book'));
        }
        if ($thankYouPageID > 0 && !ThankYouPage::exists($thankYouPageID)) {
            $this->error->add(t('The thank-you page is not there anymore. Choose another one.'));
        }
        if (mb_strlen($buttonText) > 60) {
            $this->error->add(t('The text of the button can have up to %s characters.', 60));
        }
        if ($color === null) {
            $this->error->add(t('Choose a color such as %s.', Color::DEFAULT));
        }
        if (!in_array($floatingButton, ['', ...Settings::POSITIONS], true)) {
            $this->error->add(t('Choose where the floating button goes.'));
        }
        if ($floatingButton !== '' && $typedLink === '') {
            $this->error->add(t('The floating button needs your booking link.'));
        }

        $bookingPage = $link && !$this->error->has() ? $this->app->make(Client::class)->check($link) : null;
        if ($bookingPage && $bookingPage->isMissing()) {
            $this->error->add(t('Smarfle does not know this booking link. Copy it again from Smarfle.'));
        }

        if ($this->error->has()) {
            return $this->view();
        }

        $this->settings()->save($link, $thankYouPageID, $buttonText, $color, $floatingButton);
        // Pages and blocks may be cached with the old link or button
        $this->app->executeCommand(new ClearCacheCommand());

        if ($bookingPage && !$bookingPage->reached) {
            $this->flash('message', t('Settings saved. Smarfle could not be reached, so your booking link was not checked. Open one of your pages to see that the form works.'));
        } else {
            $this->flash('success', t('Settings saved.'));
        }

        return $this->buildRedirect($this->action());
    }

    private function settings(): Settings
    {
        return $this->app->make(Settings::class)->forSite($this->getSite());
    }
}
