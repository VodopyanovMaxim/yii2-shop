<?php

namespace app\controllers;
use Yii;
use yii\web\Controller;
use app\models\Category;
use app\models\Product;

class CatalogController extends Controller
{
    public function actionIndex(){
        $categories = Category::find()->with('subcategories')->all();
        $selectedCategories = Yii::$app->request->get('categories', []);
        if (!is_array($selectedCategories)) {
            $selectedCategories = [];
        }
        $selectedCategories = array_map('intval', $selectedCategories);
        $filteredCategories = [];
        foreach ($selectedCategories as $id) {
            if (!in_array($id, $filteredCategories)) {
                $filteredCategories[] = $id;
            }
        }
        $selectedCategories = $filteredCategories;
        $minPrice = max(0, (float) Yii::$app->request->get('minPrice', 0));
        $maxPrice = min(116000, (float) Yii::$app->request->get('maxPrice', 116000));
        $sort = Yii::$app->request->get('sort', 'name');
        $direction = Yii::$app->request->get('direction', 'asc');
        $sortColumns = [
            'name' => 'title',
            'price' => 'price',
            'quantity' => 'stock_quantity',
        ];
        $column = $sortColumns[$sort] ?? 'title';
        $order = $direction === 'desc' ? SORT_DESC : SORT_ASC;
        $query = Product::find();

        if (!empty($selectedCategories)) {
            $query->andWhere(['subcategory_id' => $selectedCategories,]);
        }
        $search = Yii::$app->request->get('search', '');
        $search = trim($search);
        $query->andWhere(['between', 'price', $minPrice, $maxPrice]);
        if (!empty($search)) {
            $query->andWhere(['like', 'title', $search]);
        }
        $products = $query->orderBy([$column => $order])->all();
        if ($sort === 'name' || $sort === 'price') {
            $availableProducts = [];
            $outOfStockProducts = [];
            foreach ($products as $product) {
                if ($product->stock_quantity > 0) {
                    $availableProducts[] = $product;
                } else {
                    $outOfStockProducts[] = $product;
                }
            }
            $products = array_merge($availableProducts, $outOfStockProducts);
        }

        return $this->render('index', [
            'categories' => $categories,
            'products' => $products,
            'selectedCategories' => $selectedCategories,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'search' => $search,
        ]);
    }
}