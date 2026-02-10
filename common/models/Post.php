<?php

namespace common\models;

use yii\db\ActiveRecord;
use yii\web\UploadedFile;

class Post extends ActiveRecord
{
    public $imageFiles;

    public static function tableName()
    {
        return '{{%post}}';
    }

    public function rules()
    {
        return [
            [['title', 'content'], 'required'],
            [['content'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['user_id', 'created_at', 'updated_at'], 'integer'],
            [['imageFiles'], 'file', 'extensions' => 'png, jpg, jpeg', 'maxFiles' => 10],
        ];
    }

    public function upload()
    {
        if (!$this->imageFiles) {
            return true; // Rasm majburiy bo'lmasa
        }

        $uploadPath = \Yii::getAlias('@frontend/web/uploads/posts/');

        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $sortOrder = 0;
        foreach ($this->imageFiles as $file) {
            $fileName = uniqid() . '.' . $file->extension;
            $filePath = $uploadPath . $fileName;

            if ($file->saveAs($filePath)) {
                // PostImage jadvaliga saqlash
                $postImage = new PostImage();
                $postImage->post_id = $this->id;
                $postImage->image = 'uploads/posts/' . $fileName;
                $postImage->sort_order = $sortOrder++;

                if (!$postImage->save()) {
                    \Yii::error('PostImage saqlanmadi: ' . json_encode($postImage->errors));
                    return false;
                }
            } else {
                return false;
            }
        }

        return true;
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public
    function getComments()
    {
        return $this->hasMany(Comment::class, ['post_id' => 'id']);
    }

    public
    function getLikes()
    {
        return $this->hasMany(Like::class, ['post_id' => 'id']);
    }

    public function getUserLike()
    {
        return $this->hasOne(Like::class, ['post_id' => 'id'])
            ->where(['user_id' => \Yii::$app->user->id]);
    }

    public
    function getImages()
    {
        return $this->hasMany(PostImage::class, ['post_id' => 'id']);
    }

    public function getLikeCountValue()
    {
        return $this->hasMany(Like::class, ['post_id' => 'id'])
            ->where(['type' => 1])
            ->count();
    }

    public function getDislikeCountValue()
    {
        return $this->hasMany(Like::class, ['post_id' => 'id'])
            ->where(['type' => 0])
            ->count();
    }

}