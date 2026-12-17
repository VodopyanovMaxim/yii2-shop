<?php
use yii\bootstrap5\Nav;

$isAdmin = !Yii::$app->user->isGuest && Yii::$app->user->identity->is_admin;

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
        'url' => ['/tracker/index'],
    ],
];

$adminItems = [
    [
        'label' => 'Products',
        'url' => ['/admin-panel/products'],
    ],
    [
        'label' => 'Categories',
        'url' => ['/admin-panel/categories'],
    ],
    [
        'label' => 'Deliveries',
        'url' => ['/admin-panel/deliveries'],
    ],
    [
        'label' => 'Process Package',
        'url' => ['/admin-panel/process-package'],
    ],
];
?>

<aside class="page-sidebar">
    <?= Nav::widget([
        'options' => ['class' => 'navbar-nav'],
        'items' => $items,
        'activateItems' => true,
        'activateParents' => true,
    ]) ?>
    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->is_admin): ?>
        <hr>
        <?= Nav::widget([
            'options' => ['class' => 'navbar-nav'],
            'items' => $adminItems,
            'activateItems' => true,
            'activateParents' => true,
        ]) ?>
    <?php endif; ?>
</aside>