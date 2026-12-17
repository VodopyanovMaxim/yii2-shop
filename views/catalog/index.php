
<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Wishlist;
/** @var yii\web\View $this */
/** @var app\models\Category[] $categories */
/** @var app\models\Product[] $products */
$this->title = 'Catalog'; 
?>

<div class="two-column-page">
    <aside class="page-sidebar">
        <h2>Categories</h2>
        <div class="category-list">
            <?php foreach ($categories as $category): ?>
                <div class="category-group">
                    <div class="category-title"><?= Html::encode($category->name) ?></div>
                    <div class="subcategory-list">
                        <?php foreach ($category->subcategories as $subcategory): ?>
                            <label>
                                <input type="checkbox" name="categories[]" value="<?= $subcategory->id ?>" >
                                <?= Html::encode($subcategory->name) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <hr>
        <p>Price range</p>
        <div class="price-filter">
            <div class="price-values">
                <span id="min-price-value">0 ₴</span>
                <span id="max-price-value">116000 ₴</span>
            </div>
            <div class="range-slider">
                <input type="range" id="min-price" min="0" max="116000" step="100" value="0">
                <input type="range" id="max-price" min="0" max="116000" step="100" value="116000">
            </div>
        </div>
    </aside>

    <main class="catalog-content">
        <?php foreach ($products as $product): ?>
            <article class="product-card">
                <a href="<?= Url::to(['/product/view','id' => $product->id]) ?>">
                    <img
                        src="<?= Html::encode($product->image_url) ?>"
                        alt="<?= Html::encode($product->title) ?>"
                    >
                    <h2 class="product-list-title"><?= Html::encode($product->title) ?></h2>
                </a>
                <div>
                    <?php if (Html::encode($product->stock_quantity) < 1): ?>
                        <p class="text-secondary">
                            Out of stock
                        </p>
                    <?php else: ?>     
                        <p>
                            <?= Html::encode($product->price) ?> ₴ 
                        </p>
                    <?php endif; ?>
                </div>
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
</div>

<?php
$js = <<<'JS'
const minSlider = document.getElementById('min-price');
const maxSlider = document.getElementById('max-price');

const minValue = document.getElementById('min-price-value');
const maxValue = document.getElementById('max-price-value');

function updatePriceRange() {
    let min = Number(minSlider.value);
    let max = Number(maxSlider.value);

    if (min > max - 100) {
        if (document.activeElement === minSlider) {
            minSlider.value = max - 100;
            min = max - 100;
        } else {
            maxSlider.value = min + 100;
            max = min + 100;
        }
    }
    minValue.textContent = min.toLocaleString() + ' ₴';
    maxValue.textContent = max.toLocaleString() + ' ₴';
}
minSlider.addEventListener('input', updatePriceRange);
maxSlider.addEventListener('input', updatePriceRange);
JS;
$this->registerJs($js);
?>
