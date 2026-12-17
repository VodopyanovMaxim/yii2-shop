<?php

namespace app\models;

use yii\db\ActiveRecord;

class Wishlist extends ActiveRecord
{
    public static function tableName()
    {
        return 'wishlist';
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }
}