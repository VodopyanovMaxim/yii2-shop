<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

?>
<footer id="footer" class="mt-auto py-3 bg-body-tertiary">
    <div class="container">
        <div class="row text-body-secondary">
            <div class="col-md-6 text-center text-md-start  fs-18">&copy;
                <?= Html::encode("Maksym Vodopianov") ?> <?= date('Y') ?>
            </div>
            <div class="col-md-6 text-center text-md-end fs-18">
               <?= Html::encode("+38 (068)-199-63-90") ?>
            </div>
        </div>
    </div>
</footer>
