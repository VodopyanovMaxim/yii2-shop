
<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
/** @var app\models\Order[] $orders */

$statuses = [
    'Pending approval' => 'Pending approval',
    'Processing' => 'Processing',
    'En route' => 'En route',
    'Delivered' => 'Delivered',
    'Lost' => 'Lost',
];
?>

<div class="two-column-page">
    <?= $this->render('/layouts/_sidebar') ?>
    <main class="catalog-content">
        <h2>Process Package</h2>
        <div class="product-list">
            <?php if (empty($orders)): ?>
                <div>
                    <p>No orders found</p>
                </div>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <article class="product-list-item">
                        <div>
                            <h2 class="product-list-title">
                                <?= Html::encode('order-' . $order->id) ?>
                            </h2>
                            <p>
                                <?= Html::encode($order->address) ?>
                            </p>
                        </div>
                        <div class="ms-auto">
                            <span>Created</span>
                            <p>
                                <?= $order->created_at ? Yii::$app->formatter->asDate($order->created_at, 'php:d.m.Y') : 'n/a' ?>
                            </p>
                        </div>
                        <div>
                            <span>Date received</span>
                            <p>
                                <?= $order->finished_at ? Yii::$app->formatter->asDate($order->finished_at, 'php:d.m.Y'): 'n/a' ?>
                            </p>
                        </div>
                        <div>
                            <span>Status</span>
                            <?php $form = ActiveForm::begin([
                                'action' => ['process-package'],
                                'method' => 'post',
                                'options' => [
                                    'class' => 'd-flex gap-2 align-items-center',
                                ],
                            ]); ?>
                                <?= Html::hiddenInput('orderId', $order->id
                                ) ?>
                                <?= Html::dropDownList('status', $order->status,
                                    $statuses,
                                    [
                                        'class' => 'form-select',
                                        'required' => true,
                                        'onchange' => "
                                            const button = this.form.querySelector('button[type=submit]');
                                            button.classList.toggle('btn-primary', this.value !== this.dataset.initial);
                                            button.classList.toggle('btn-secondary', this.value === this.dataset.initial);
                                        ",
                                    ]
                                ) ?>
                                <?= Html::submitButton('Save',
                                    [
                                        'class' => 'btn btn-secondary rounded-0',
                                    ]
                                ) ?>
                            <?php ActiveForm::end(); ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</div>
