<?php

declare(strict_types=1);

namespace Concrete\Package\SmarfleBooking;

use Concrete\Core\Asset\AssetList;
use Concrete\Core\Database\Connection\Connection;
use Concrete\Core\Package\Package;
use Smarfle\Booking\FloatingButton;

defined('C5_EXECUTE') or die('Access Denied.');

class Controller extends Package
{
    protected $pkgHandle = 'smarfle_booking';

    protected $appVersionRequired = '9.3.0';

    protected $phpVersionRequired = '8.1';

    protected $pkgVersion = '0.9.0';

    protected $pkgAutoloaderRegistries = ['src' => 'Smarfle\Booking'];

    public function getPackageName()
    {
        return t('Smarfle Booking');
    }

    public function getPackageDescription()
    {
        return t('Take bookings on your website with your Smarfle booking form.');
    }

    public function install()
    {
        $package = parent::install();
        $this->installContentFile('install.xml');

        return $package;
    }

    public function upgrade()
    {
        parent::upgrade();
        $this->installContentFile('install.xml');
    }

    /**
     * Concrete removes the blocks and the settings page; their empty tables and the settings are removed here.
     */
    public function uninstall()
    {
        parent::uninstall();

        $db = $this->app->make(Connection::class);
        $db->executeStatement('DROP TABLE IF EXISTS btSmarfleBookingForm, btSmarfleBookingButton');
        $db->delete('Config', ['configNamespace' => $this->pkgHandle]);
    }

    public function on_start()
    {
        $assets = AssetList::getInstance();
        $assets->register('javascript', 'smarfle_booking', 'js/booking.js', ['version' => $this->pkgVersion], $this);
        $assets->register('css', 'smarfle_booking', 'css/booking.css', ['version' => $this->pkgVersion], $this);
        $assets->registerGroup('smarfle_booking', [['javascript', 'smarfle_booking'], ['css', 'smarfle_booking']]);

        $this->app->make('director')->addListener('on_page_view', function ($event) {
            $this->app->make(FloatingButton::class)->addTo($event->getPageObject());
        });
    }
}
