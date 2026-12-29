<?php

declare(strict_types=1);

namespace Concrete\Package\SmarfleBooking\Block\SmarfleBookingButton;

use Concrete\Core\Block\BlockController;
use Smarfle\Booking\BookingBlock;
use Smarfle\Booking\Color;
use Smarfle\Booking\Settings;

defined('C5_EXECUTE') or die('Access Denied.');

class Controller extends BlockController
{
    use BookingBlock {
        edit as private editBooking;
        view as private viewBooking;
        validate as private validateBooking;
        save as private saveBooking;
    }

    /**
     * @var string|null
     */
    public $buttonText;

    /**
     * @var string|null
     */
    public $buttonColor;

    protected $btTable = 'btSmarfleBookingButton';

    protected $btDefaultSet = 'form';

    protected $btInterfaceWidth = 520;

    protected $btInterfaceHeight = 640;

    protected $btCacheBlockOutput = true;

    protected $btCacheBlockOutputOnPost = true;

    protected $btCacheBlockOutputForRegisteredUsers = true;

    protected $btExportPageColumns = ['thankYouPageID'];

    public function getBlockTypeName()
    {
        return t('Smarfle Book Now Button');
    }

    public function getBlockTypeDescription()
    {
        return t('A button that opens your Smarfle booking form on top of the page.');
    }

    public function edit()
    {
        $this->editBooking();
        $this->set('buttonText', (string) $this->buttonText);
        $this->set('buttonColor', (string) Color::parse($this->buttonColor));
        $this->set('colorPicker', $this->app->make('helper/form/color'));
    }

    public function view()
    {
        $this->viewBooking();
        $settings = $this->app->make(Settings::class);
        $this->set('text', trim((string) $this->buttonText) ?: $settings->buttonText());
        $this->set('color', Color::parse($this->buttonColor) ?? $settings->buttonColor());
    }

    public function validate($args)
    {
        $errors = $this->validateBooking($args);
        if (mb_strlen(trim((string) ($args['buttonText'] ?? ''))) > 60) {
            $errors->add(t('The text of the button can have up to %s characters.', 60), 'buttonText');
        }
        $color = trim((string) ($args['buttonColor'] ?? ''));
        if ($color !== '' && Color::parse($color) === null) {
            $errors->add(t('Choose a color such as %s.', Color::DEFAULT), 'buttonColor');
        }

        return $errors;
    }

    public function save($args)
    {
        $args['buttonText'] = trim((string) ($args['buttonText'] ?? ''));
        $args['buttonColor'] = (string) Color::parse($args['buttonColor'] ?? '');

        $this->saveBooking($args);
    }
}
