<?php

namespace common\models;

class PostImage extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'post_image';
    }

    public function rules()
    {
        return [
            [['post_id', 'image'], 'required'],
            [['post_id', 'sort_order'], 'integer'],
            [['image'], 'string', 'max' => 255],
        ];
    }

    public function getPost()
    {
        return $this->hasOne(Post::class, ['id' => 'post_id']);
    }
}