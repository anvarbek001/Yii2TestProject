<?php

namespace common\models;

use yii\db\ActiveRecord;

class Like extends ActiveRecord
{
    public static function tableName()
    {
        return 'like';
    }

    public function rules()
    {
        return [
            [['user_id', 'post_id', 'type'], 'required'],
            [['user_id', 'post_id', 'type', 'created_at', 'updated_at'], 'integer'],
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getPost()
    {
        return $this->hasOne(Post::class, ['id' => 'post_id']);
    }
}