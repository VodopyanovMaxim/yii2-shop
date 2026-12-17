<?php
namespace app\controllers;
use yii\web\Controller;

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