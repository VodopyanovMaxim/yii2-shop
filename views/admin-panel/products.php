<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
/** @var app\models\Product[] $products */
/** @var app\models\Product $newProduct */
?>

<div class="two-column-page">
    <?= $this->render('/layouts/_sidebar') ?>
    <main class="catalog-content">
        <div class="product-list">
            <button class="btn btn-outline-secondary rounded-0 w-100" type="button" onclick="toggleProductForm('new-product-form')">
                Register new product
            </button>

            <div id="new-product-form" class='admin-form-wrap' style="display: none;">
                <?php $form = ActiveForm::begin([
                    'action' => ['products'], 
                    'method' => 'post',
                    'options' => ['class' => 'admin-form']
                    ]); 
                    ?>
                <?= $form->field($newProduct, 'title') ?>
                <?= $form->field($newProduct, 'description')->textarea() ?>
                <?= $form->field($newProduct, 'image_url') ?>
                <?= $form->field($newProduct, 'price') ?>
                <?= $form->field($newProduct, 'stock_quantity') ?>
                <?= $form->field($newProduct, 'subcategory_id')->dropDownList(
                    \yii\helpers\ArrayHelper::map(
                        \app\models\Subcategory::find()->all(),
                        'id',
                        'name'
                    ),
                    ['prompt' => 'Select subcategory']
                ) ?>
                <?= Html::submitButton('Create', ['class' => 'btn btn-primary',]) ?>
                <?php ActiveForm::end(); ?>
            </div>
            <?php foreach ($products as $product): ?>
                <article class="product-list-item">
                    <img src="<?= Html::encode($product->image_url) ?>" alt="<?= Html::encode($product->title) ?>" class="product-list-thumb">
                    <div>
                        <h2 class="product-list-title">
                            <?= Html::encode($product->title) ?>
                        </h2>
                        <p>ID: <?= $product->id ?></p>
                    </div>
                    <div class="ms-auto">
                        <span>In stock</span>
                        <p><?= $product->stock_quantity ?></p>
                    </div>
                    <div>
                        <span>Price</span>
                        <p><?= Html::encode($product->price) ?>₴</p>
                    </div>
                    <div>
                        <span>Edit</span>
                        <i
                            class="bi bi-pencil text-primary"
                            role="button"
                            onclick="toggleProductForm('edit-product-<?= $product->id ?>')"
                        ></i>
                    </div>
                </article>

                <div id="edit-product-<?= $product->id ?>" class='admin-form-wrap' style="display: none;">
                    <?php $form = ActiveForm::begin([
                        'action' => ['update', 'id' => $product->id],
                        'method' => 'post',
                        'options' => ['class' => 'admin-form']
                    ]); ?>
                    <?= $form->field($product, 'title') ?>
                    <?= $form->field($product, 'description')->textarea() ?>
                    <?= $form->field($product, 'image_url') ?>
                    <?= $form->field($product, 'price') ?>
                    <?= $form->field($product, 'stock_quantity') ?>
                    <?= $form->field($product, 'subcategory_id')->dropDownList(
                        \yii\helpers\ArrayHelper::map(
                            \app\models\Subcategory::find()->all(),
                            'id',
                            'name'
                        ),
                        ['prompt' => 'Select subcategory']
                    ) ?>
                    <?= Html::submitButton('Save', ['class' => 'btn btn-primary',]) ?>
                    <button type="button" class="btn btn-outline-secondary" onclick="toggleProductForm('edit-product-<?= $product->id ?>')">
                        Cancel
                    </button>
                    <?php ActiveForm::end(); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</div>

<?php
$this->registerJs(<<<JS
window.toggleProductForm = function(id) {
    const form = document.getElementById(id);
    if (!form) {
        return;
    }
    form.style.display =
        form.style.display === 'none' ? 'block' : 'none';
};
JS);
?>