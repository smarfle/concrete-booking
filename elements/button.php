<?php

defined('C5_EXECUTE') or die('Access Denied.');

/**
 * @var Smarfle\Booking\BookingLink $link
 * @var string $service
 * @var string $text
 * @var string $color
 * @var string $thankYouUrl
 * @var string $formTitle
 * @var string $class
 */

use Smarfle\Booking\Color;

?>
<a class="<?= h(trim("smarfle-booking-button {$class}")) ?>"
   href="<?= h($link->pageUrl($service)) ?>"
   style="background-color: <?= h($color) ?>; color: <?= h(Color::textOn($color)) ?>"
   data-smarfle-booking-open="<?= h($link->formUrl($service)) ?>"
   data-form-title="<?= h($formTitle) ?>"
   data-close-text="<?= h(t('Close')) ?>"
   <?php if ($thankYouUrl !== '') { ?>data-thank-you="<?= h($thankYouUrl) ?>"<?php } ?>
><?= h($text) ?></a>
