<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

$itemsLeft = [
    [
        'label' => 'Login',
        'url' => ['/user/security/login'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label' => 'Sign Up',
        'url' => ['/user/registration/register'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label' => Html::encode(Yii::$app->user->identity?->username ?? ''),
        'url' => ['/profile/index'],
        'visible' => !Yii::$app->user->isGuest,
        'linkOptions' => [
            'class' => 'profile-name',
        ],
    ],
    [
        'label' => '<i class="bi bi-door-open"></i>',
        'url' => ['/user/security/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class' => 'nav-link logout text-danger d-flex align-items-center',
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
            'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top hom-button logo']
        ],
    ) ?>

    <?= Html::beginForm(['/catalog/index'], 'get', [
        'class' => 'searchbar-wrap',
    ]) ?>
        <?= Html::textInput('search', Yii::$app->request->get('search', ''), [
            'class' => 'searchbar',
            'type' => 'search',
            'placeholder' => 'Search products...',
        ]) ?>

        <?php foreach ((array) Yii::$app->request->get('categories', []) as $categoryId): ?>
        <?= Html::hiddenInput('categories[]', $categoryId) ?>
        <?php endforeach; ?>
        <?= Html::hiddenInput('minPrice', Yii::$app->request->get('minPrice', 0)) ?>
        <?= Html::hiddenInput('maxPrice', Yii::$app->request->get('maxPrice', 116000)) ?>
        <?= Html::hiddenInput('sort', Yii::$app->request->get('sort', 'name')) ?>
        <?= Html::hiddenInput('direction', Yii::$app->request->get('direction', 'asc')) ?>

        <button type="submit" class="btn btn-secondary">
            <i class="bi bi-search"></i>
        </button>

    <?= Html::endForm() ?>

    <?= Nav::widget(
        [
            'options' => ['class' => 'navbar-nav ms-auto align-items-center'],
            'encodeLabels' => false,
            'items' => $itemsLeft,
        ],
    ) ?>
    <?php NavBar::end() ?>
</header>
