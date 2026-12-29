<?php

declare(strict_types=1);

namespace Smarfle\Booking;

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * Reads the colors Concrete's color picker sends.
 */
final class Color
{
    public const DEFAULT = '#2563eb';

    /**
     * Turns #abc, #aabbcc or rgb(1, 2, 3) into #aabbcc. Null if it is not a color.
     */
    public static function parse(?string $color): ?string
    {
        $color = strtolower(trim((string) $color));
        if (preg_match('~^#([0-9a-f])([0-9a-f])([0-9a-f])$~', $color, $m)) {
            return "#{$m[1]}{$m[1]}{$m[2]}{$m[2]}{$m[3]}{$m[3]}";
        }
        if (preg_match('~^#[0-9a-f]{6}$~', $color)) {
            return $color;
        }
        if (preg_match('~^rgb\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*\)$~', $color, $m) && max($m[1], $m[2], $m[3]) <= 255) {
            return sprintf('#%02x%02x%02x', $m[1], $m[2], $m[3]);
        }

        return null;
    }

    /**
     * Black or white, whichever is easier to read on the color.
     */
    public static function textOn(string $color): string
    {
        $light = 0.0;
        foreach ([1 => 0.2126, 3 => 0.7152, 5 => 0.0722] as $start => $weight) {
            $part = hexdec(substr($color, $start, 2)) / 255;
            $light += $weight * ($part <= 0.04045 ? $part / 12.92 : (($part + 0.055) / 1.055) ** 2.4);
        }

        return 1.05 / ($light + 0.05) >= ($light + 0.05) / 0.05 ? '#ffffff' : '#000000';
    }
}
