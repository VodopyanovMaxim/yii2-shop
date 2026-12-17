<?php
namespace app\controllers;
use Yii;
use yii\web\Controller;
use app\models\Order;

class TrackerController extends Controller
{
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/user/security/login']);
        }
        $orders = Order::find() ->where(['user_id' => Yii::$app->user->id])->with(['orderItems.product', 'delivery'])->orderBy(['created_at' => SORT_DESC])->all();
        return $this->render('index', ['orders' => $orders,]);
    }
}
