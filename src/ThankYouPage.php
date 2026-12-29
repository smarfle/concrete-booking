<?php

declare(strict_types=1);

namespace Smarfle\Booking;

use Concrete\Core\Page\Page;

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * The page a visitor sees after a booking.
 */
final class ThankYouPage
{
    public static function exists(int $pageID): bool
    {
        return self::find($pageID) !== null;
    }

    /**
     * The address of the first page that is still there. Empty: the form shows its own confirmation.
     */
    public static function url(int ...$pageIDs): string
    {
        foreach ($pageIDs as $pageID) {
            $page = self::find($pageID);
            if ($page) {
                return (string) $page->getCollectionLink();
            }
        }

        return '';
    }

    private static function find(int $pageID): ?Page
    {
        $page = $pageID > 0 ? Page::getByID($pageID, 'ACTIVE') : null;

        return $page && !$page->isError() && !$page->isInTrash() ? $page : null;
    }
}
