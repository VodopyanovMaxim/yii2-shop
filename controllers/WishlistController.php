<?php
namespace app\controllers;
use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\Wishlist;
class WishlistController extends Controller
{
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/user/security/login']);
        }
        $wishlistItems = Wishlist::find()->where(['user_id' => Yii::$app->user->id])->with('product')->all();
        return $this->render('index', [
            'items' => $wishlistItems,
        ]);
    }

    public function actionWishlist($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/user/security/login']);
        }
        $userId = Yii::$app->user->id;
        $exists = Wishlist::findOne(['user_id' => $userId, 'product_id' => $id,]);
        if ($exists === null) {
            $wishlist = new Wishlist();
            $wishlist->user_id = $userId;
            $wishlist->product_id = $id;
            if($wishlist->save()){
            Yii::$app->session->setFlash(
                'success',
                'Product added to wishlist.'
            );
            }
        } else {
            $exists->delete();
            Yii::$app->session->setFlash(
                'success',
                'Product removed from wishlist.'
            );
        }
        return $this->redirect(Yii::$app->request->referrer ?: ['/wishlist/index']);
}
}
