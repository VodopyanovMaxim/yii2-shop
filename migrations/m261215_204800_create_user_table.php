<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user}}`.
 */
class m261215_204800_create_user_table extends Migration
{
public function safeUp()
{
    $this->createTable('{{%user}}', [
        'id' => $this->primaryKey(),
        'username' => $this->string(50)->notNull()->unique(),
        'email' => $this->string(255)->notNull()->unique(),
        'password_hash' => $this->string()->notNull(),
        'is_admin' => $this->boolean()->notNull()->defaultValue(false),
        'created_at' => $this->integer()->notNull(),
    ]);
}

public function safeDown()
{
    $this->dropTable('{{%user}}');
}
}
