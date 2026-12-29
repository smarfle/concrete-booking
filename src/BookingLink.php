<?php

declare(strict_types=1);

namespace Smarfle\Booking;

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * The addresses of one business's booking form on Smarfle.
 */
final class BookingLink
{
    private const LINK = '~^(?:https?://)?(?:www\.)?smarfle\.com/(?:p|w|embed/book)/([a-z0-9-]+)(?:[/?#].*)?$~i';

    private const SERVICE = '~^[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}$~i';

    private const SOURCE = ['utm_source' => 'concretecms', 'utm_medium' => 'addon'];

    public function __construct(
        public readonly string $slug
    ) {
    }

    /**
     * Reads a link such as https://www.smarfle.com/p/your-business/book. Null if it is not a booking link.
     */
    public static function parse(?string $link): ?self
    {
        return preg_match(self::LINK, trim((string) $link), $match) ? new self(strtolower($match[1])) : null;
    }

    public static function isServiceID(string $service): bool
    {
        return (bool) preg_match(self::SERVICE, $service);
    }

    /**
     * The form that is shown inside a page, starting with one service if given.
     */
    public function formUrl(string $service = ''): string
    {
        return "https://www.smarfle.com/embed/book/{$this->slug}?" . $this->query($service);
    }

    /**
     * The full booking page, for visitors without JavaScript.
     */
    public function pageUrl(string $service = ''): string
    {
        return "https://www.smarfle.com/p/{$this->slug}/book?" . $this->query($service);
    }

    /**
     * The link as the owner sees it in Smarfle.
     */
    public function shortUrl(): string
    {
        return "https://www.smarfle.com/p/{$this->slug}/book";
    }

    private function query(string $service): string
    {
        return http_build_query(self::SOURCE + (self::isServiceID($service) ? ['service' => $service] : []));
    }
}
