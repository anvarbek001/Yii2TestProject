<?php

namespace frontend\controllers;

use common\models\Post;
use Yii;
use yii\web\Controller;
use yii\web\Response;
use common\models\Like;

class LikeController extends Controller
{
    public $enableCsrfValidation = false;

    public function actionIndex()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Debug uchun
        \Yii::error('Like action called', 'like');
        \Yii::error('POST data: ' . json_encode(Yii::$app->request->post()), 'like');

        if (!Yii::$app->request->isAjax) {
            return [
                'success' => false,
                'error' => 'Faqat AJAX so\'rovlar qabul qilinadi'
            ];
        }

        $postId = Yii::$app->request->post('postId');
        $type = Yii::$app->request->post('type', 1);
        $userId = Yii::$app->user->id;

        \Yii::error("PostID: $postId, Type: $type, UserID: $userId", 'like');

        if (!$userId) {
            return [
                'success' => false,
                'error' => 'Login qiling!'
            ];
        }

        if (!$postId) {
            return [
                'success' => false,
                'error' => 'Post ID topilmadi'
            ];
        }

        $like = Like::findOne([
            'post_id' => $postId,
            'user_id' => $userId
        ]);

        if ($like) {
            if ($like->type == $type) {
                $like->delete();
                $likeCount = Like::find()->where(['post_id' => $postId, 'type' => 1])->count();
                $disLikeCount = Like::find()->where(['post_id' => $postId, 'type' => 0])->count();
                return [
                    'success' => true,
                    'newType' => $like->type,
                    'likeCount' => $likeCount ?? 0,
                    'disLikeCount' => $disLikeCount ?? 0,
                    'action' => 'removed',
                    'message' => 'Like o\'chirildi'
                ];
            } else {
                $like->type = $type;
                $like->updated_at = time();
                if ($like->save()) {
                    $likeCount = Like::find()->where(['post_id' => $postId, 'type' => 1])->count();
                    $disLikeCount = Like::find()->where(['post_id' => $postId, 'type' => 0])->count();
                    return [
                        'success' => true,
                        'newType' => $like->type,
                        'likeCount' => $likeCount ?? 0,
                        'disLikeCount' => $disLikeCount ?? 0,
                        'action' => 'updated',
                        'message' => 'Like yangilandi'
                    ];
                } else {
                    return [
                        'success' => false,
                        'error' => 'Yangilashda xatolik',
                        'errors' => $like->errors
                    ];
                }
            }
        } else {
            $like = new Like();
            $like->post_id = $postId;
            $like->user_id = $userId;
            $like->type = $type;
            $like->created_at = time();
            $like->updated_at = time();

            if ($like->save()) {
                \Yii::error('Like saqlandi: ' . $like->id, 'like');
                $likeCount = Like::find()->where(['post_id' => $postId, 'type' => 1])->count();
                $disLikeCount = Like::find()->where(['post_id' => $postId, 'type' => 0])->count();

                $post = Post::findOne($postId);

                if ($post) {
                    $likeCount = $post->likeCountValue;
                    $dislikeCount = $post->dislikeCountValue;
                } else {
                    $likeCount = 0;
                    $dislikeCount = 0;
                }

                return [
                    'success' => true,
                    'action' => 'added',
                    'newType' => $like->type,
                    'likeCount' => $likeCount ?? 0,
                    'disLikeCount' => $disLikeCount ?? 0,
                    'message' => 'Like qo\'shildi'
                ];
            } else {
                \Yii::error('Like saqlanmadi: ' . json_encode($like->errors), 'like');
                return [
                    'success' => false,
                    'error' => 'Saqlashda xatolik',
                    'errors' => $like->errors
                ];
            }
        }
    }
}