<?php

namespace app\controllers;

use Yii;

use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;
use yii\web\ForbiddenHttpException;

use app\models\Product;
use app\models\Cart;
use app\models\CartItem;
use app\models\Delivery;
use app\models\Order;
use app\models\OrderItem;

class CartController extends Controller
{
    // Логіка сторінки
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/user/security/login']);
        }

        $cart = Cart::findOne(['user_id' => Yii::$app->user->id,]);
        $deliveries = Delivery::find()->all();
        $cartItems = [];
        if ($cart !== null) {
            $cartItems = CartItem::find()->where(['cart_id' => $cart->id])->with('product')->all();
        }
        return $this->render('index', [
            'items' => $cartItems,
            'deliveries' => $deliveries,
            
        ]);
    }

    // Логіка дій
    public function actionAdd($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/user/security/login']);
        }
        $product = Product::findOne($id);
        if ($product === null) {
            throw new NotFoundHttpException('Product not found.');
        }
        if ($product->stock_quantity <= 0) {
            Yii::$app->session->setFlash('error', 'Product is out of stock.');
            return $this->goBack();
        }
        $cart = Cart::findOne([
            'user_id' => Yii::$app->user->id,
        ]);
        if ($cart === null) {
            $cart = new Cart();
            $cart->user_id = Yii::$app->user->id;
            $cart->save();
        }

        $cartItem = CartItem::findOne([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
        ]);

        if ($cartItem == null) {
            $cartItem = new CartItem();
            $cartItem->cart_id = $cart->id;
            $cartItem->product_id = $product->id;
            $cartItem->quantity = 1;
            $cartItem->price = $product->price;
        }

        if ($cartItem->save()) {
            Yii::$app->session->setFlash(
                'success',
                'Product added to cart.'
            );
        }
        return $this->redirect(Yii::$app->request->referrer ?? Yii::$app->homeUrl);
    }

    public function actionRemove($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/user/security/login']);
        }
        $cart = Cart::findOne([
            'user_id' => Yii::$app->user->id,
        ]);
        if ($cart === null) {
            return $this->redirect(['/cart']);
        }
        $cartItem = CartItem::findOne([
            'cart_id' => $cart->id,
            'product_id' => $id,
        ]);
        if ($cartItem !== null) {
            $cartItem->delete();
            Yii::$app->session->setFlash(
                'success',
                'Product removed from cart.'
            );
        }
        return $this->redirect(Yii::$app->request->referrer ?? ['/cart']);
    }

/* Логіка покупки */

    public function actionCheckout()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/user/security/login']);
        }
        if (!Yii::$app->request->isPost) {
            throw new BadRequestHttpException('Invalid request.');
        }
        $userId = Yii::$app->user->id;
        $cart = Cart::findOne(['user_id' => $userId]);
        if (!$cart) {
            return $this->redirect(['/cart']);
        }
        $cartItems = CartItem::find()->where(['cart_id' => $cart->id])->with('product')->all();
        if (empty($cartItems)) {
            Yii::$app->session->setFlash('error', 'Your cart is empty.');
            return $this->redirect(['/cart']);
        }

        /* Валідація */
        $address = trim(Yii::$app->request->post('address', ''));
        $deliveryId = Yii::$app->request->post('delivery_method');
        $paymentMethod = Yii::$app->request->post('payment_method');
        if ($address === '') {
            Yii::$app->session->setFlash('error', 'Enter your address.');
            return $this->redirect(['/cart']);
        }
        if (!in_array($paymentMethod, ['cash', 'card'], true)) {
            Yii::$app->session->setFlash('error', 'Invalid payment method.');
            return $this->redirect(['/cart']);
        }
        $delivery = Delivery::findOne($deliveryId);
        if (!$delivery) {
            Yii::$app->session->setFlash('error', 'Select a valid delivery method.');
            return $this->redirect(['/cart']);
        }
        /* Підрахунок */
        $itemsTotal = 0;
        foreach ($cartItems as $item) {
            if ($item->product->stock_quantity < 1) {
                Yii::$app->session->setFlash(
                    'error',
                    'Cannot checkout: "' . $item->product->title . '" is out of stock. Remove item from cart or await stock replenishment.'
                );
                return $this->redirect(['/cart']);
            }
            $itemsTotal += (float)$item->price * (int)$item->quantity;
        }
        $deliveryCost = (float)$delivery->cost;
        $totalPrice = $itemsTotal + $deliveryCost;
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $order = new Order();
            $order->user_id = $userId;
            $order->delivery_id = $delivery->id;
            $order->address = $address;
            $order->payment_method = $paymentMethod;
            $order->created_at = date('Y-m-d H:i:s');
            $order->status = 'Pending approval';
            $order->total_price = $totalPrice;
            $order->delivery_cost = $deliveryCost;
            if (!$order->save()) {
                throw new \RuntimeException(
                    'Order save error: ' .
                    json_encode($order->errors, JSON_UNESCAPED_UNICODE)
                );
        }

        foreach ($cartItems as $cartItem) {
            $product = Product::findOne($cartItem->product_id);
            if ($product === null) {
                throw new \RuntimeException('Product not found: ' . $cartItem->product_id);
            }
            if ($product->stock_quantity < $cartItem->quantity) {
                throw new \RuntimeException('Not enough stock for product: ' . $product->title);
            }
            $orderItem = new OrderItem();
            $orderItem->order_id = $order->id;
            $orderItem->product_id = $product->id;
            $orderItem->quantity = $cartItem->quantity;
            $orderItem->price = $cartItem->price;
            if (!$orderItem->save()) {
                throw new \RuntimeException(
                    'Order item save error: ' .
                    json_encode($orderItem->errors, JSON_UNESCAPED_UNICODE)
                );
            }
            $product->stock_quantity -= $cartItem->quantity;
            if (!$product->save(false)) {
                throw new \RuntimeException('Failed to update product stock: ' . $product->title);
            }
        }
            CartItem::deleteAll(['cart_id' => $cart->id]);
            $transaction->commit();
            Yii::$app->session->setFlash('success','Order has been successfully placed.');
            return $this->redirect(['/cart']);
        } catch (\Throwable $exception) {
            if ($transaction->isActive) {
                $transaction->rollBack();
            }
            Yii::error($exception->getMessage(), __METHOD__);
            Yii::$app->session->setFlash('error', 'Failed to place order. Please try again.');
            return $this->redirect(['/cart']);
        }
    }

}
