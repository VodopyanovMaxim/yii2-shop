
<?php
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
/** @var app\models\CartItem[] $items */
/** @var app\models\Delivery[] $deliveries */
$totalPrice = 0;
?>

<div class="two-column-page">
    <?= $this->render('/layouts/_sidebar') ?>

    <main class="catalog-content">
        <?php if (empty($items)): ?>
            <div class="text-center">
                <h2>Cart is empty</h2>
            </div>
        <?php else: ?>
            <div id="cart-content">
                <div class="product-list">
                    <?php foreach ($items as $item): ?>
                        <?php
                            $product = $item->product;
                            $itemTotal = $item->product->price  * $item->quantity;
                            $totalPrice += $itemTotal;
                        ?>
                        <article class="product-list-item">
                            <img
                                src="<?= Html::encode($product->image_url) ?>"
                                alt="<?= Html::encode($product->title) ?>"
                                class="product-list-thumb"
                            >
                            <div>
                                <h2 class="product-list-title">
                                    <?= Html::encode($product->title) ?>
                                </h2>
                                <p>
                                    <?= Html::encode(mb_strimwidth($product->description ?? '', 0, 60, '...')) ?>
                                </p>
                            </div>
                            <div class="ms-auto">
                                <span>Amount</span>
                                <p><?= $item->quantity ?> items</p>
                            </div>
                            <div>
                                <span>Price</span>
                                <p><?= Html::encode($item->product->price ) ?>₴</p>
                            </div>
                            <div>
                                <span>Subtotal</span>
                                <p><?= number_format($itemTotal, 2) ?>₴</p>
                            </div>
                            <div>
                                <span>Remove</span>
                                <?= Html::beginForm(
                                    ['/cart/remove', 'id' => $product->id], 'post'
                                ) ?>
                                    <?= Html::submitButton(
                                        '<i class="bi bi-trash"></i>',
                                        [
                                            'class' => 'btn text-danger rounded-0',
                                            'encode' => false,
                                        ]
                                    ) ?>
                                <?= Html::endForm() ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div class="product-actions ms-auto margin-top-30">
                    <span class="product-checkout-price">
                        <?= number_format($totalPrice, 2) ?>₴
                    </span>
                    <button
                        type="button"
                        class="btn btn-primary rounded-0"
                        onclick="showCheckout()"
                    >
                        Checkout
                    </button>

                </div>
            </div>


<!-- Розмітка оплати !-->
            <div id="checkout-content" class="checkout-content" style="display: none;">
                <section class="checkout-control">
                    <h2>Checkout</h2>
                    <?php $form = ActiveForm::begin([
                        'action' => ['/cart/checkout'],
                        'method' => 'post',
                        'options' => [
                            'class' => 'admin-form'
                        ]
                    ]); ?>
                    <div class="checkout-field">
                        <p>Delivery address</p>
                        <?= Html::textInput(
                            'address',
                            '',
                            [
                                'class' => 'form-control',
                                'placeholder' => 'Enter your delivery address',
                                'required' => true,
                            ]
                        ) ?>
                    </div>
                   <div class="checkout-row">
    <p>Delivery method</p>
    <select
        name="delivery_method"
        id="delivery-method"
        class="form-select"
        required
    >
        <option value="">Select delivery method</option>

        <?php foreach ($deliveries as $delivery): ?>
            <option
                value="<?= Html::encode($delivery->id) ?>"
                data-cost="<?= Html::encode((float)$delivery->cost) ?>"
            >
                <?= Html::encode(
                    $delivery->company . ' - ' .
                    $delivery->type . ' (' .
                    number_format((float)$delivery->cost, 2) . '₴)'
                ) ?>
            </option>
        <?php endforeach; ?>

    </select>
</div>
                    <div class="checkout-row">
                        <p>Payment method</p>
                        <?= Html::dropDownList(
                            'payment_method',
                            'cash',
                            [
                                'cash' => 'Cash on delivery',
                                'card' => 'Credit card',
                            ],
                            [
                                'class' => 'form-select',
                                'id' => 'payment-method',
                                'onchange' => 'togglePaymentMethod()',
                            ]
                        ) ?>
                    </div>
                    <div id="card-details" class="checkout-card-details" style="display: none;">
                        <label class="form-label">
                            Card number
                        </label>
                        <input
                            type="text"
                            class="form-control mb-3"
                            placeholder="XXXX-XXXX-XXXX-XXXX"
                            maxlength="17"
                            inputmode="numeric"
                            id="card-number"
                        >
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">
                                    Expiration date
                                </label>
                                <input
                                    type="text"
                                    class="form-control mb-3"
                                    placeholder="MM/YY"
                                    maxlength="5"
                                    id="card-expiry"
                                >
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    CVV
                                </label>
                                <input
                                    type="password"
                                    class="form-control mb-3"
                                    placeholder="123"
                                    maxlength="3"
                                    inputmode="numeric"
                                    id="card-cvv"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="checkout-buttons">
                        <?= Html::submitButton(
                            'Confirm order',
                            [
                                'class' => 'btn btn-primary rounded-0'
                            ]
                        ) ?>
                        <button type="button" class="btn btn-outline-secondary rounded-0" onclick="hideCheckout()">
                            Back to cart
                        </button>
                    </div>
                    <?php ActiveForm::end(); ?>
                </section>


                <section class="checkout-overview">
                    <h2>Order overview</h2>
                    <?php foreach ($items as $item): ?>
                        <?php $itemTotal = $item->product->price * $item->quantity;?>
                        <article class="checkout-overview-item">
                            <div class="checkout-overview-product">
                                <h3 class="product-list-title">
                                    <?= Html::encode($item->product->title) ?>
                                </h3>
                            </div>
                            <div>
                                <p><?= $item->quantity ?> item x <?= Html::encode($item->product->price)?>₴ = <?= number_format($itemTotal, 2) ?>₴</p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                   <div class="checkout-total">
                        <div>
                            <span>Items:</span>
                            <p><?= number_format($totalPrice, 2) ?>₴</p>
                        </div>
                        <div>
                            <span>Delivery:</span>
                            <p id="checkout-delivery-price">0.00₴</p>
                        </div>
                        <div>
                            <span>Total:</span>
                            <p id="checkout-total-price" data-base-total="<?= Html::encode($totalPrice) ?>">
                                <?= number_format($totalPrice, 2) ?>₴
                            </p>
                        </div>
                    </div>

                </section>
            </div>
        <?php endif; ?>
    </main>
</div>


<?php
$this->registerJs(<<<JS
window.showCheckout = function() {
    document.getElementById('cart-content').style.display = 'none';
    document.getElementById('checkout-content').style.display = 'flex';
};

window.hideCheckout = function() {
    document.getElementById('checkout-content').style.display = 'none';
    document.getElementById('cart-content').style.display = 'block';
};

window.togglePaymentMethod = function() {
    const method = document.getElementById('payment-method').value;
    const cardDetails = document.getElementById('card-details');
    cardDetails.style.display = method === 'card' ? 'block' : 'none';
};

window.updateCheckoutTotal = function() {
    const deliverySelect = document.getElementById('delivery-method');
    const totalElement = document.getElementById('checkout-total-price');
    const deliveryElement = document.getElementById('checkout-delivery-price');
    const baseTotal = parseFloat(totalElement.dataset.baseTotal) || 0;
    const selectedOption = deliverySelect.options[deliverySelect.selectedIndex];
    const deliveryCost = selectedOption.value ? parseFloat(selectedOption.dataset.cost) || 0 : 0;
    const total = baseTotal + deliveryCost;
    deliveryElement.textContent = deliveryCost.toFixed(2) + '₴';
    totalElement.textContent = total.toFixed(2) + '₴';
};
document.getElementById('delivery-method').addEventListener(
    'change',
    window.updateCheckoutTotal
);
JS);

?>
