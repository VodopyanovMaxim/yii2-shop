<?php
use yii\helpers\Html;
/** @var app\models\Product[] $product */
?>

<button
    type="button"
    class="btn btn-outline-secondary rounded-0"
    onclick="history.back()"
>
    <i class="bi bi-arrow-left"></i> Back
</button>

<div class="product-page-layout">
    <img
        src="<?= Html::encode($product->image_url) ?>"
        alt="<?= Html::encode($product->title) ?>"
        class="product-page-image"
    >
    <section class="product-page-description">
    <h2><?= Html::encode($product->title) ?></h2>
    <p><?= Html::encode($product->description) ?></p>
    <div class="product-card-footer">
        <p class="<?= Html::encode($product->stock_quantity) < 1 ? 'text-secondary' : '' ?>">
                <?= Html::encode($product->price) ?> ₴
        </p>
        <?php if (Html::encode($product->stock_quantity) < 1): ?>
            <p class="text-secondary">
                Out of stock
            </p>
        <?php else: ?>     
            <p>
                <?= Html::encode($product->stock_quantity) ?> in stock
            </p>
        <?php endif; ?>

        <div class="product-actions">
            <?php if (Html::encode($product->stock_quantity) >= 1): ?>
                <?= Html::beginForm(
                    ['/cart/add', 'id' => $product->id],
                    'post'
                ) ?>
                <?= Html::submitButton('Add to Cart', [
                    'class' => 'btn btn-primary rounded-0',
                    'disabled' => $product->stock_quantity <= 0,
                ]) ?>
                <?= Html::endForm() ?>
            <?php endif; ?>

            <button class="btn btn-outline-secondary rounded-0">
                Wishlist <i class="bi bi-heart"></i>
            </button>
        </div>
    </div>
    </section>
     
</div>