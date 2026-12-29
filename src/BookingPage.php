<?php

declare(strict_types=1);

namespace Smarfle\Booking;

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * What Smarfle says about one booking link.
 */
final class BookingPage
{
    /**
     * @param array<string, string> $services names by ID, as the booking form lists them
     */
    public function __construct(
        public readonly bool $reached,
        public readonly string $businessName = '',
        public readonly bool $takesBookings = false,
        public readonly array $services = [],
    ) {
    }

    /**
     * Smarfle answered, and no business has this link.
     */
    public function isMissing(): bool
    {
        return $this->reached && $this->businessName === '';
    }
}
