
<?php
use yii\helpers\Html;

/** @var app\models\Order[] $orders */
?>

<div class="two-column-page">
    <?= $this->render('/layouts/_sidebar') ?>
    <main class="catalog-content">
            <?php if (empty($orders)): ?>
                <h2>No active orders</h2>
            <?php else: ?>
                <div class="product-list">
                    <?php foreach ($orders as $order): ?>
                        <article class="product-list-item">
                            <div>
                                <h2 class="product-list-title">
                                    <?= Html::encode('Order #' . $order->id) ?>
                                </h2>

                                <p>
                                    <?= Html::encode($order->address) ?>
                                </p>
                            </div>
                            <div class="ms-auto product-tail">
                                <span>Status</span>
                                <p><?= Html::encode($order->status) ?></p>
                            </div>
                            <div class="product-tail">
                                <span>Date sent</span>
                                <p>
                                    <?= $order->created_at ? Yii::$app->formatter->asDate($order->created_at, 'php:d.m.Y') : 'n/a' ?>
                                </p>
                            </div>
                            <div class="product-tail">
                                <span>Date received</span>
                                <p>
                                    <?= $order->finished_at ? Yii::$app->formatter->asDate($order->finished_at, 'php:d.m.Y') : 'n/a' ?>
                                </p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
    </main>
</div>
