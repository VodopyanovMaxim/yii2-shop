
<?php
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
/** @var app\models\Category[] $categories */
/** @var app\models\Subcategory[] $subcategories */
/** @var app\models\Category $newCategory */
/** @var app\models\Subcategory $newSubcategory */
?>

<div class="two-column-page">
    <?= $this->render('/layouts/_sidebar') ?>
    <main class="catalog-content">
        <div class="product-list">
            <button class="btn btn-outline-secondary rounded-0 w-100"
                type="button"
                onclick="toggleProductForm('new-category-form')">
                Register new category
            </button>
            <div id="new-category-form" class="admin-form-wrap" style="display: none;">
                <?php $form = ActiveForm::begin([
                    'action' => ['categories'],
                    'method' => 'post',
                    'options' => ['class' => 'admin-form']
                ]); ?>
                <?= $form->field($newCategory, 'name') ?>
                <?= Html::submitButton('Create', [
                    'class' => 'btn btn-primary'
                ]) ?>
                <?php ActiveForm::end(); ?>
            </div>
            <?php foreach ($categories as $category): ?>
                <article class="product-list-item">
                    <div>
                        <h2 class="product-list-title">
                            <?= Html::encode($category->name) ?>
                        </h2>
                        <p>ID: <?= $category->id ?></p>
                    </div>
                    <div class="ms-auto">
                        <span>Edit</span>
                        <i class="bi bi-pencil text-primary"
                            role="button"
                            onclick="toggleProductForm('edit-category-<?= $category->id ?>')">
                        </i>
                    </div>
                </article>
                <div id="edit-category-<?= $category->id ?>" class="admin-form-wrap" style="display: none;">
                    <?php $form = ActiveForm::begin([
                        'action' => ['update-category', 'id' => $category->id],
                        'method' => 'post',
                        'options' => ['class' => 'admin-form']
                    ]); ?>
                    <?= $form->field($category, 'name') ?>
                    <?= Html::submitButton('Save', [
                        'class' => 'btn btn-primary'
                    ]) ?>
                    <button type="button"
                        class="btn btn-outline-secondary"
                        onclick="toggleProductForm('edit-category-<?= $category->id ?>')">
                        Cancel
                    </button>
                    <?php ActiveForm::end(); ?>
                </div>
            <?php endforeach; ?>

            <button class="btn btn-outline-secondary rounded-0 w-100 margin-top-30"
                type="button"
                onclick="toggleProductForm('new-subcategory-form')">
                Register new subcategory
            </button>
            <div id="new-subcategory-form" class="admin-form-wrap" style="display: none;">
                <?php $form = ActiveForm::begin([
                    'action' => ['categories'],
                    'method' => 'post',
                    'options' => ['class' => 'admin-form']
                ]); ?>
                <?= $form->field($newSubcategory, 'name') ?>
                <?= $form->field($newSubcategory, 'category_id')->dropDownList(
                    ArrayHelper::map($categories, 'id', 'name'),
                    ['prompt' => 'Select category']
                ) ?>
                <?= Html::submitButton('Create', [
                    'class' => 'btn btn-primary'
                ]) ?>
                <?php ActiveForm::end(); ?>
            </div>

            <?php foreach ($subcategories as $subcategory): ?>
                <article class="product-list-item">
                    <div class="product-id-head">
                        <h2 class="product-list-title">
                            <?= Html::encode($subcategory->name) ?>
                        </h2>
                        <p>ID: <?= $subcategory->id ?></p>
                    </div>
                    <div class="ms-auto product-tail">
                        <span>Category</span>
                        <p>
                            <?= Html::encode($subcategory->category->name ?? 'Unknown') ?>
                        </p>
                    </div>
                    <div >
                        <span>Edit</span>
                        <i class="bi bi-pencil text-primary" role="button" onclick="toggleProductForm('edit-subcategory-<?= $subcategory->id ?>')"></i>
                    </div>
                </article>
                <div id="edit-subcategory-<?= $subcategory->id ?>" class="admin-form-wrap" style="display: none;">
                    <?php $form = ActiveForm::begin([
                        'action' => ['update-subcategory', 'id' => $subcategory->id],
                        'method' => 'post',
                        'options' => ['class' => 'admin-form']
                    ]); ?>
                    <?= $form->field($subcategory, 'name') ?>
                    <?= $form->field($subcategory, 'category_id')->dropDownList(
                        ArrayHelper::map($categories, 'id', 'name'),
                        ['prompt' => 'Select category']
                    ) ?>
                    <?= Html::submitButton('Save', [
                        'class' => 'btn btn-primary'
                    ]) ?>
                    <button type="button"
                        class="btn btn-outline-secondary"
                        onclick="toggleProductForm('edit-subcategory-<?= $subcategory->id ?>')">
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
