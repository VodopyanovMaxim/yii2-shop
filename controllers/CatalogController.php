<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Category;
use app\models\Product;

class CatalogController extends Controller
{
    public function actionIndex()
    {
        $categories = Category::find()->with('subcategories')->all();
        $products = Product::find()->all();

        return $this->render('index', [
            'categories' => $categories,
            'products' => $products,
        ]);
    }
}