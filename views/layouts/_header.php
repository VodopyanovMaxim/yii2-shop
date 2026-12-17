<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

$itemsLeft = [
    [
        'label' => 'Login/Sign Up',
        'url' => ['/site/login'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label' => Html::encode(Yii::$app->user->identity?->username ?? ''),
        'url' => ['/profile/index'],
        'visible' => !Yii::$app->user->isGuest,
    ],
    [
        'label' => '',
        'url' => ['/site/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class' => 'nav-link logout bi bi-door-open text-danger d-flex align-items-center',
        ],
        'visible' => !Yii::$app->user->isGuest,
    ],
    [
        'label' => '<i class="bi bi-heart" style="font-size: 24px;"></i>',
        'url' => ['/wishlist/index'],
    ],
    [
        'label' => '<i class="bi bi-cart4" style="font-size: 24px;"></i>',
        'url' => ['/cart/index'],
    ],

    
];

?>
<header id="header">
    <?php NavBar::begin(
        [
            'brandLabel' => "Catalog",
            'brandUrl' => Yii::$app->homeUrl,
            'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top hom-button']
        ],
    ) ?>
    <form class="searchbar-wrap" action="#" method="get">
        <input
            class="searchbar"
            type="search"
            name="search"
            placeholder="Search products..."
            class="form-control"
        >
        <button type="submit" class="btn btn-secondary">
            <i class="bi bi-search"></i>
        </button>
    </form>

    <?= Nav::widget(
        [
            'options' => ['class' => 'navbar-nav ms-auto align-items-center'],
            'encodeLabels' => false,
            'items' => $itemsLeft,
        ],
    ) ?>
    <?php NavBar::end() ?>
</header>
