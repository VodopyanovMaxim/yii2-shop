<?php

namespace app\models;

use Yii;
/**
 * This is the model class for table "order".
 *
 * @property int $id
 * @property int $user_id
 * @property int $delivery_id
 * @property string $address
 * @property string $payment_method
 * @property string $created_at
 * @property string|null $finished_at
 * @property string $status
 * @property string $total_price
 * @property string $delivery_cost
 *
 * @property Delivery $delivery
 * @property OrderItem[] $orderItems
 * @property User $user
 */
class Order extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%order}}';
    }

    public function rules()
    {
        return [
            [['finished_at'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'Pending approval'],
            [['total_price', 'delivery_cost'], 'default', 'value' => 0.00],

            [['user_id', 'delivery_id', 'address', 'payment_method'], 'required'],

            [['user_id', 'delivery_id'], 'integer'],
            [['created_at', 'finished_at'], 'safe'],

            [['total_price', 'delivery_cost'], 'number'],

            [['address'], 'string'],
            [['payment_method'], 'string', 'max' => 60],
            [['status'], 'string', 'max' => 50],

            [['delivery_id'], 'exist',
                'skipOnError' => true,
                'targetClass' => Delivery::class,
                'targetAttribute' => ['delivery_id' => 'id']
            ],

            [['user_id'], 'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => ['user_id' => 'id']
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'delivery_id' => 'Delivery',
            'address' => 'Address',
            'payment_method' => 'Payment Method',
            'created_at' => 'Created At',
            'finished_at' => 'Finished At',
            'status' => 'Status',
            'total_price' => 'Total Price',
            'delivery_cost' => 'Delivery Cost',
        ];
    }

    public function getDelivery()
    {
        return $this->hasOne(Delivery::class, ['id' => 'delivery_id']);
    }

    public function getOrderItems()
    {
        return $this->hasMany(OrderItem::class, ['order_id' => 'id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
