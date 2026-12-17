
<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var app\models\Delivery[] $deliveries */
/** @var app\models\Delivery $newDelivery */
/** @var app\models\Order[] $orders */
?>

<div class="two-column-page">
    <?= $this->render('/layouts/_sidebar') ?>
    <main class="catalog-content">
        <div class="product-list">
            <button class="btn btn-outline-secondary rounded-0 w-100"
                type="button"
                onclick="toggleProductForm('new-delivery-form')">
                Register new delivery
            </button>
            <div id="new-delivery-form" class="admin-form-wrap" style="display: none;">
                <?php $form = ActiveForm::begin([
                    'action' => ['deliveries'],
                    'method' => 'post',
                    'options' => ['class' => 'admin-form']
                ]); ?>
                <?= $form->field($newDelivery, 'company') ?>
                <?= $form->field($newDelivery, 'type') ?>
                <?= $form->field($newDelivery, 'cost') ?>
                <?= Html::submitButton('Create', [
                    'class' => 'btn btn-primary'
                ]) ?>
                <?php ActiveForm::end(); ?>
            </div>
            <?php foreach ($deliveries as $delivery): ?>
                <article class="product-list-item">
                    <div class="product-id-head">
                        <h2 class="product-list-title">
                            <?= Html::encode($delivery->company) ?>
                        </h2>
                        <p>
                            ID: <?= $delivery->id ?>
                        </p>
                    </div>
                    <div class="ms-auto product-tail">
                        <span>Type</span>
                        <p><?= Html::encode($delivery->type) ?></p>
                    </div>
                    <div  class="product-tail">
                        <span>Cost</span>
                        <p><?= Html::encode($delivery->cost) ?>₴</p>
                    </div>
                    <div>
                        <span>Edit</span>
                        <i class="bi bi-pencil text-primary"
                            role="button"
                            onclick="toggleProductForm('edit-delivery-<?= $delivery->id ?>')">
                        </i>
                    </div>
                </article>
                <div id="edit-delivery-<?= $delivery->id ?>" class="admin-form-wrap" style="display: none;">
                    <?php $form = ActiveForm::begin([
                        'action' => ['update-delivery', 'id' => $delivery->id],
                        'method' => 'post',
                        'options' => ['class' => 'admin-form']
                    ]); ?>
                    <?= $form->field($delivery, 'company') ?>
                    <?= $form->field($delivery, 'type') ?>
                    <?= $form->field($delivery, 'cost') ?>
                    <?= Html::submitButton('Save', [
                        'class' => 'btn btn-primary'
                    ]) ?>
                    <button type="button" class="btn btn-outline-secondary" onclick="toggleProductForm('edit-delivery-<?= $delivery->id ?>')">Cancel</button>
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
