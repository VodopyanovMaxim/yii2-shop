<?php
namespace app\controllers;
use yii\web\Controller;
use Yii;
class ProfileController extends Controller
{
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/user/security/login']);
        }
        return $this->render('index');
    }
}