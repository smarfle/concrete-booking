<?php

declare(strict_types=1);

namespace Smarfle\Booking;

use Concrete\Core\Application\Application;
use Concrete\Core\Config\Repository\Repository;
use Concrete\Core\Entity\Site\Site;

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * The settings of one site, kept in Concrete's database configuration. The package controller removes them when the
 * package is uninstalled.
 */
class Settings
{
    public const POSITIONS = ['left', 'right'];

    private readonly Repository $config;

    private Site $site;

    public function __construct(Application $app)
    {
        $this->config = $app->make('config/database');
        $this->site = $app->make('site')->getSite();
    }

    public function forSite(Site $site): self
    {
        $settings = clone $this;
        $settings->site = $site;

        return $settings;
    }

    public function link(): ?BookingLink
    {
        $slug = (string) $this->get('business');

        return $slug === '' ? null : new BookingLink($slug);
    }

    public function thankYouPageID(): int
    {
        return (int) $this->get('thank_you_page');
    }

    public function buttonText(): string
    {
        return (string) $this->get('button_text') ?: t('Book now');
    }

    public function buttonColor(): string
    {
        return Color::parse($this->get('button_color')) ?? Color::DEFAULT;
    }

    /**
     * Where the floating button is: left, right, or empty when it is off.
     */
    public function floatingPosition(): string
    {
        $position = (string) $this->get('floating_button');

        return in_array($position, self::POSITIONS, true) ? $position : '';
    }

    public function save(?BookingLink $link, int $thankYouPageID, string $buttonText, string $buttonColor, string $floatingPosition): void
    {
        $this->set('business', $link->slug ?? '');
        $this->set('thank_you_page', $thankYouPageID);
        $this->set('button_text', $buttonText);
        $this->set('button_color', $buttonColor);
        $this->set('floating_button', $floatingPosition);
    }

    private function get(string $name): mixed
    {
        return $this->config->get($this->key($name));
    }

    private function set(string $name, mixed $value): void
    {
        $this->config->save($this->key($name), $value);
    }

    private function key(string $name): string
    {
        return "smarfle_booking::sites.{$this->site->getSiteID()}.{$name}";
    }
}
