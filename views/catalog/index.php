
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
        <?= Html::beginForm(['catalog/index'], 'get', ['id' => 'filter-form',]) ?>

        <?= Html::hiddenInput('search', $search ?? '') ?>
        <?= Html::hiddenInput('sort', Yii::$app->request->get('sort', 'name')) ?>
        <?= Html::hiddenInput('direction', Yii::$app->request->get('direction', 'asc')) ?>
        <div class="category-list">
            <?php foreach ($categories as $category): ?>
                <div class="category-group">
                    <div class="category-title">
                        <?= Html::encode($category->name) ?>
                    </div>

                    <div class="subcategory-list">
                        <?php foreach ($category->subcategories as $subcategory): ?>
                            <label>
                               <?= Html::checkbox(
                                    'categories[]',
                                    in_array($subcategory->id, $selectedCategories),
                                    [
                                        'value' => $subcategory->id,
                                        'onchange' => 'this.form.submit()',
                                    ]
                                ) ?>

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
                <span id="min-price-value">
                    <?= number_format($minPrice, 0, '.', ' ') ?> ₴
                </span>
                <span id="max-price-value">
                    <?= number_format($maxPrice, 0, '.', ' ') ?> ₴
                </span>
            </div>

            <?= Html::hiddenInput('minPrice', $minPrice, [
                'id' => 'min-price-input',
            ]) ?>
            <?= Html::hiddenInput('maxPrice', $maxPrice, [
                'id' => 'max-price-input',
            ]) ?>
            <div class="range-slider">
                <input
                    type="range"
                    id="min-price"
                    min="0"
                    max="116000"
                    step="100"
                    value="<?= $minPrice ?>"
                    onchange="this.form.submit()"
                >
                <input
                    type="range"
                    id="max-price"
                    min="0"
                    max="116000"
                    step="100"
                    value="<?= $maxPrice ?>"
                    onchange="this.form.submit()"
                >
            </div>
        </div>
        <?= Html::endForm() ?>
    </aside>

    <div class="w-100">
        <?= Html::beginForm(['catalog/index'], 'get', [
                'class' => 'd-flex gap-2 justify-content-end mb-3',
            ]) ?>
            <?php foreach ($selectedCategories as $categoryId): ?>
                <?= Html::hiddenInput('categories[]', $categoryId) ?>
            <?php endforeach; ?>
            <?= Html::hiddenInput('minPrice', $minPrice) ?>
            <?= Html::hiddenInput('maxPrice', $maxPrice) ?>
            <?= Html::hiddenInput('search', $search ?? '') ?>
            <?= Html::dropDownList(
                'sort',
                Yii::$app->request->get('sort', 'name'),
                [
                    'name' => 'Name',
                    'price' => 'Price',
                    'quantity' => 'Quantity',
                ],
                [
                    'class' => 'form-select rounded-0',
                    'style' => 'width: 180px;',
                    'onchange' => 'this.form.submit()',
                ]
            ) ?>

            <?php
            $direction = Yii::$app->request->get('direction', 'asc');
            ?>
            <?= Html::hiddenInput('search', $search ?? '') ?>
            <?= Html::hiddenInput('direction', $direction, ['id' => 'sort-direction']) ?>
            <?= Html::button(
                $direction === 'asc'
                    ? '<i class="bi bi-sort-up"></i>'
                    : '<i class="bi bi-sort-down"></i>',
                [
                    'class' => 'btn btn-outline-secondary rounded-0',
                    'encode' => false,
                    'type' => 'button',
                    'onclick' => "
                        const input = document.getElementById('sort-direction');
                        input.value = input.value === 'asc' ? 'desc' : 'asc';
                        this.form.submit();
                    ",
                ]
            ) ?>

        <?= Html::endForm() ?>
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
</div>

<?php
$js = <<<'JS'
const minSlider = document.getElementById('min-price');
const maxSlider = document.getElementById('max-price');
const minValue = document.getElementById('min-price-value');
const maxValue = document.getElementById('max-price-value');
const minInput = document.getElementById('min-price-input');
const maxInput = document.getElementById('max-price-input');

function updatePriceRange() {
    let min = Number(minSlider.value);
    let max = Number(maxSlider.value);
    if (min > max - 100) {
        if (document.activeElement === minSlider) {
            min = max - 100;
            minSlider.value = min;
        } else {
            max = min + 100;
            maxSlider.value = max;
        }
    }
    minValue.textContent = min.toLocaleString("uk-UA") + ' ₴';
    maxValue.textContent = max.toLocaleString("uk-UA") + ' ₴';
    minInput.value = min;
    maxInput.value = max;
}

minSlider.addEventListener('input', updatePriceRange);
maxSlider.addEventListener('input', updatePriceRange);
minSlider.addEventListener('change', () => {
    updatePriceRange();
    document.getElementById('filter-form').submit();
});
maxSlider.addEventListener('change', () => {
    updatePriceRange();
    document.getElementById('filter-form').submit();
});
JS;
$this->registerJs($js);
?>
