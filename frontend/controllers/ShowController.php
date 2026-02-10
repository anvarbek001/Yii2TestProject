<?php

namespace frontend\controllers;

use common\models\Comment;
use common\models\Post;
use Yii;
use yii\web\Controller;
use yii\web\Request;

class ShowController extends Controller
{
    public function actionIndex($id)
    {
        $post = Post::find()->where(['id' => $id])->with(['comments.user', 'images'])->one();
        $commentModel = new Comment();
        return $this->render('index', ['post' => $post, 'commentModel' => $commentModel]);
    }

    public function actionUpdate($id)
    {
        $comment = Comment::findOne($id);

        if (!$comment) {
            Yii::$app->session->setFlash('error', 'Comment topilmadi');
            return $this->redirect(['site/index']);
        }

        if (Yii::$app->request->isPost) {
            $comment->text = Yii::$app->request->post('comment');
            $comment->updated_at = time();

            if ($comment->save()) {
                Yii::$app->session->setFlash('success', 'Comment muvaffaqiyatli yangilandi');
                return $this->redirect(['show/index', 'id' => $comment->post_id]);
            } else {
                Yii::$app->session->setFlash('error', 'Xatolik: ' . json_encode($comment->errors));
            }
        }

        return $this->redirect(['site/index']);
    }

    public function actionDelete($id)
    {
        $comment = Comment::findOne($id);

        if (!$comment) {
            Yii::$app->session->setFlash('error', 'Comment topilmadi');
            return $this->redirect(['site/index']);
        }

        $postId = $comment->post_id;

        if ($comment->delete()) {
            Yii::$app->session->setFlash('success', 'Comment muvaffaqiyatli o\'chirildi');
            return $this->redirect(['show/index', 'id' => $postId]);
        } else {
            Yii::$app->session->setFlash('error', 'Comment o\'chirishda xatolik');
            return $this->redirect(['show/index', 'id' => $postId]);
        }
    }
}