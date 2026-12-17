<?php
namespace app\controllers;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\Order;
use app\models\Delivery;
use app\models\Category;
use app\models\Subcategory;
use Yii;
use app\models\Product;
use yii\filters\AccessControl;

class AdminPanelController extends Controller
{
    public function behaviors(): array
        {
            return [
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [
                        [
                            'allow' => true,
                            'matchCallback' => function ($rule, $action) {
                                return !Yii::$app->user->isGuest && (bool) Yii::$app->user->identity->is_admin;
                            },
                        ],
                    ],
                ],
            ];
        }

    public function actionProducts()
    {
        $products = Product::find()->all();
        $newProduct = new Product();
        if ($newProduct->load(Yii::$app->request->post()) && $newProduct->save()
        ) {
            return $this->redirect(['products']);
        }
        return $this->render('products', [
            'products' => $products,
            'newProduct' => $newProduct,
        ]);
    }

    public function actionUpdate($id)
    {
        $product = Product::findOne($id);
        if ($product === null) {
            throw new NotFoundHttpException('Product not found.');
        }
        if ($product->load(Yii::$app->request->post()) && $product->save()
        ) {
            return $this->redirect(['products']);
        }
        return $this->redirect(['products']);
    }

    public function actionCategories()
    {
        $categories = Category::find()->all();
        $subcategories = Subcategory::find()->all();
        $newCategory = new Category();
        $newSubcategory = new Subcategory();
        if ($newCategory->load(Yii::$app->request->post()) && $newCategory->save()
        ) {
            return $this->redirect(['categories']);
        }
        if ($newSubcategory->load(Yii::$app->request->post()) && $newSubcategory->save()
        ) {
            return $this->redirect(['categories']);
        }
        return $this->render('categories', [
            'categories' => $categories,
            'subcategories' => $subcategories,
            'newCategory' => $newCategory,
            'newSubcategory' => $newSubcategory,
        ]);
    }

    public function actionDeliveries()
    {
        $deliveries = Delivery::find()->all();
        $orders = Order::find()->with(['user', 'delivery'])->all();
        $newDelivery = new Delivery();
        if ($newDelivery->load(Yii::$app->request->post()) && $newDelivery->save()
        ) {
            return $this->redirect(['deliveries']);
        }
        return $this->render('deliveries', [
            'deliveries' => $deliveries,
            'newDelivery' => $newDelivery,
            'orders' => $orders,
        ]);
    }

    public function actionUpdateCategory($id)
    {
        $category = Category::findOne($id);
        if ($category === null) {
            throw new NotFoundHttpException('Category not found.');
        }
        if ( $category->load(Yii::$app->request->post()) && $category->save()) {
            return $this->redirect(['/admin-panel/categories']);
        }
        return $this->redirect(['/admin-panel/categories']);
    }

    public function actionUpdateSubcategory($id)
    {
        $subcategory = Subcategory::findOne($id);
        if ($subcategory === null) {
            throw new NotFoundHttpException('Subcategory not found.');
        }
        if ($subcategory->load(Yii::$app->request->post()) && $subcategory->save()) {
            return $this->redirect(['/admin-panel/categories']);
        }
        return $this->redirect(['/admin-panel/categories']);
    }

    public function actionUpdateDelivery($id)
    {
        $delivery = Delivery::findOne($id);
        if ($delivery === null) {
            throw new NotFoundHttpException('Delivery not found.');
        }
        if ($delivery->load(Yii::$app->request->post()) && $delivery->save()) {
            return $this->redirect(['/admin-panel/deliveries']);
        }
        return $this->redirect(['/admin-panel/deliveries']);
    }

/* Логіка обробки посилок */
public function actionProcessPackage()
{
    if (Yii::$app->request->isPost) {
        $orderId = Yii::$app->request->post('orderId');
        $newStatus = Yii::$app->request->post('status');
        $order = Order::findOne($orderId);
        if ($order === null) {
            throw new \yii\web\NotFoundHttpException('Order not found.');
        }

        $order->status = $newStatus;
        if ($newStatus === 'Delivered') {
            if (empty($order->finished_at)) {
                $order->finished_at = date('Y-m-d H:i:s');
            }
        } else {
            $order->finished_at = null;
        }
        
        if ($order->save()) {
            Yii::$app->session->setFlash(
                'success',
                'Order status successfully updated.'
            );
        } else {
            Yii::$app->session->setFlash(
                'error',
                'Error updating order status.'
            );
        }
        return $this->redirect(['process-package']);
    }
    $orders = Order::find()->with(['orderItems.product', 'delivery'])->orderBy(['created_at' => SORT_DESC])->all();
    return $this->render('process-package', [
        'orders' => $orders,
    ]);
}

}