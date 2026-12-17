<?php
declare(strict_types=1);
/** @var yii\web\View $this */
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

$items = [
    [
        'label' => 'Profile',
        'url' => ['/profile/index'],
    ],
    [
        'label' => 'Wishlist',
        'url' => ['/wishlist/index'],
    ],
    [
        'label' => 'Cart',
        'url' => ['/cart/index'],
    ],
    [
        'label' => 'Tracker',
        'url' => ['/profile/tracker'],
    ],
];

?>
<div class="two-column-page">
    <?= $this->render('/layouts/_sidebar') ?>
    <main class="catalog-content">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRjP77UJ1DiUYu8we4P5lY0SZP7L1bn789bnFQ-ufEAow&s">
        <p><?= Html::encode(Yii::$app->user->identity?->username ?? 'Username') ?></p>
        <p>Account created<?= Html::encode(Yii::$app->user->identity?->username ?? 'Unknown') ?></p>
    </main>
</div>