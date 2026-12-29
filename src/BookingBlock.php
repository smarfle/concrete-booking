<?php

declare(strict_types=1);

namespace Smarfle\Booking;

use Concrete\Core\Error\ErrorList\ErrorList;

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * What both blocks share: the service the form starts with, the thank-you page and the title of the form.
 */
trait BookingBlock
{
    /**
     * @var string|null
     */
    public $service;

    /**
     * @var int|string|null
     */
    public $thankYouPageID;

    /**
     * @var string|null
     */
    public $formTitle;

    public function add()
    {
        $this->edit();
    }

    public function edit()
    {
        $settings = $this->app->make(Settings::class);
        $link = $settings->link();
        $service = (string) $this->service;

        $services = ['' => t('Let visitors choose')];
        if ($link) {
            $services += $this->app->make(Client::class)->bookingPage($link)->services;
        }
        if ($service !== '' && !isset($services[$service])) {
            $services[$service] = t('The service chosen before (not on your booking form now)');
        }

        $this->set('settings', $settings);
        $this->set('form', $this->app->make('helper/form'));
        $this->set('services', $services);
        $this->set('service', $service);
        $this->set('thankYouPageID', (int) $this->thankYouPageID);
        $this->set('formTitle', (string) $this->formTitle);
        $this->set('pageSelector', $this->app->make('helper/form/page_selector'));
    }

    public function view()
    {
        $settings = $this->app->make(Settings::class);

        $this->set('link', $settings->link());
        $this->set('service', (string) $this->service);
        $this->set('thankYouUrl', ThankYouPage::url((int) $this->thankYouPageID, $settings->thankYouPageID()));
        $this->set('formTitle', trim((string) $this->formTitle) ?: t('Online booking form'));
    }

    public function registerViewAssets($outputContent = '')
    {
        $this->requireAsset('smarfle_booking');
    }

    public function validate($args)
    {
        $args = is_array($args) ? $args : [];
        $errors = $this->app->make(ErrorList::class);

        $service = (string) ($args['service'] ?? '');
        if ($service !== '' && !BookingLink::isServiceID($service)) {
            $errors->add(t('Choose a service from the list.'), 'service');
        }
        $pageID = (int) ($args['thankYouPageID'] ?? 0);
        if ($pageID > 0 && !ThankYouPage::exists($pageID)) {
            $errors->add(t('The thank-you page is not there anymore. Choose another one.'), 'thankYouPageID');
        }
        if (mb_strlen((string) ($args['formTitle'] ?? '')) > 255) {
            $errors->add(t('The title of the form can have up to %s characters.', 255), 'formTitle');
        }

        return $errors;
    }

    public function save($args)
    {
        $args['service'] = (string) ($args['service'] ?? '');
        $args['thankYouPageID'] = (int) ($args['thankYouPageID'] ?? 0);
        $args['formTitle'] = trim((string) ($args['formTitle'] ?? ''));

        parent::save($args);
    }
}
