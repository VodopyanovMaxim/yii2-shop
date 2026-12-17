<?php
namespace app\controllers;
use yii\web\Controller;
use app\models\Product;

class ProductController extends Controller
{
    public function actionView($id = null)
    {
        $product = Product::findOne($id);
        return $this->render('index', [
            'product' => $product,
        ]);
    }
}