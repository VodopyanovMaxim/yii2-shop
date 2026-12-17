<?php
declare(strict_types=1);
/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

$user = Yii::$app->user->identity;
$profile = $user?->profile;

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
        <img
            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRjP77UJ1DiUYu8we4P5lY0SZP7L1bn789bnFQ-ufEAow&s"
            alt="Profile"
        >
        <div class="d-flex flex-column">
        <h2><?= Html::encode($user?->username ?? 'Username') ?></h2>
        <p>
            Name: <?= Html::encode($profile?->name ?? 'Not specified') ?>
        </p>
        <p>
            Email: <?= Html::encode($user?->email ?? 'Not specified') ?>
        </p>
        <p>
            Location:
        <?= Html::encode(
            !empty($profile?->location) ? $profile->location : 'n/a'
        ) ?>
        </p>
        <p>
            Account created: <?= $user?->created_at ? Yii::$app->formatter->asDatetime($user->created_at): 'Unknown' ?>
        </p>
        <?= Html::a(
            'Edit profile',
            ['/user/settings/profile'],
            ['class' => 'btn btn-primary']
        ) ?>
        </div>

    </main>
</div>