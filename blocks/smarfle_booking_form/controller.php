<?php

declare(strict_types=1);

namespace Concrete\Package\SmarfleBooking\Block\SmarfleBookingForm;

use Concrete\Core\Block\BlockController;
use Smarfle\Booking\BookingBlock;

defined('C5_EXECUTE') or die('Access Denied.');

class Controller extends BlockController
{
    use BookingBlock;

    protected $btTable = 'btSmarfleBookingForm';

    protected $btDefaultSet = 'form';

    protected $btInterfaceWidth = 520;

    protected $btInterfaceHeight = 460;

    protected $btCacheBlockOutput = true;

    protected $btCacheBlockOutputOnPost = true;

    protected $btCacheBlockOutputForRegisteredUsers = true;

    protected $btExportPageColumns = ['thankYouPageID'];

    public function getBlockTypeName()
    {
        return t('Smarfle Booking Form');
    }

    public function getBlockTypeDescription()
    {
        return t('Your Smarfle booking form, inside the page.');
    }
}
