<?php

use Concrete\Core\Support\Facade\Url;

defined('C5_EXECUTE') or die('Access Denied.');
?>
<div class="alert alert-info">
    <?= t('Add your booking link first:') ?>
    <a href="<?= h((string) Url::to('/dashboard/system/smarfle_booking')) ?>" target="_blank" rel="noopener"><?= t('Smarfle Booking settings') ?></a>
</div>
