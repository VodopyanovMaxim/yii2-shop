
<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Wishlist;
/** @var app\models\Product[] $products */
$this->title = 'Catalog'; 
?>

<div class="two-column-page">
    <?= $this->render('/layouts/_sidebar') ?>

    <?php if (empty($items)): ?>
        <div class="text-center"><h2>Wishlist is empty</h2></div>
    <?php else: ?>

    <main class="catalog-content">
        <?php foreach ($items as $item): ?>
            <?php $product = $item->product; ?>
            <article class="product-card">
                <a href="<?= Url::to(['/product/view','id' => $product->id]) ?>">
                    <img
                        src="<?= Html::encode($product->image_url) ?>"
                        alt="<?= Html::encode($product->title) ?>"
                    >
                    <h2><?= Html::encode($product->title) ?></h2>
                </a>
                <p><?= Html::encode($product->price)?> ₴</p>
                <div class="product-card-footer">
  
                        <div class="product-actions">
                        <?= Html::beginForm(['/wishlist/wishlist', 'id' => $product->id],'post') ?>
                            <?php
                                $isWishlisted = Wishlist::find()->where(['user_id' => Yii::$app->user->id,'product_id' => $product->id,])->exists();
                            ?>
                            <?php if ($isWishlisted): ?>
                                <?= Html::submitButton(
                                    '<i class="bi bi-heart-fill"></i>',
                                    [
                                        'class' => 'btn btn-outline-secondary rounded-0 btn-danger text-white',
                                        'encode' => false,
                                    ]
                                ) ?>
                            <?php else: ?>     
                                <?= Html::submitButton(
                                    '<i class="bi bi-heart"></i>',
                                    [
                                        'class' => 'btn btn-outline-secondary rounded-0',
                                        'encode' => false,
                                    ]
                                ) ?>
                            <?php endif; ?>
                        <?= Html::endForm() ?>                           
                        <?php if (Html::encode($product->stock_quantity) >= 1): ?>
                            <?= Html::beginForm(['/cart/add', 'id' => $product->id], 'post') ?>
                                <?= Html::submitButton('<i class="bi bi-cart3"></i>', [
                                    'class' => 'btn btn-primary rounded-0',
                                    'disabled' => $product->stock_quantity <= 0,
                                ])?>
                            <?= Html::endForm() ?>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </main>
    <?php endif; ?>
</div>



