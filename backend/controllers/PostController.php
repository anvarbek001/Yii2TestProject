<?php

namespace backend\controllers;

use common\components\FileUploader;
use common\models\Comment;
use common\models\Post;
use common\models\PostImage;
use http\Client;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\web\UploadedFile;

class PostController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ]
                ]
            ]
        ];
    }

    public function actionIndex()
    {
        $model = new Post();

        if ($model->load(Yii::$app->request->post())) {

            $model->user_id = Yii::$app->user->id;
            $model->created_at = time();
            $model->updated_at = time();

            $model->imageFiles = UploadedFile::getInstances($model, 'imageFiles');

            if ($model->save()) {
                foreach ($model->imageFiles as $image) {
                    $imagePath = FileUploader::upload($image, 'posts');

                    if ($imagePath) {
                        $postImage = new PostImage();
                        $postImage->post_id = $model->id;
                        $postImage->image = $imagePath;
                        $postImage->save();
                    }
                }
            } else {
                Yii::$app->session->setFlash('error', 'Post saqlashda xatolik');
            }
        }

        return $this->render('index', ['model' => $model]);
    }

    public function actionStatus($id)
    {
        $comment = Comment::findOne($id);
        $comment->status = 1;
        $comment->save(false);
        Yii::$app->session->setFlash('success', 'Status o\'zgartirildi');
        return $this->redirect(['post/view', 'id' => $comment->post_id]);
    }

    public function actionUpdate($id)
    {
        $model = Post::findOne($id);

        if (!$model) {
            throw new \yii\web\NotFoundHttpException('Post topilmadi');
        }

        // Eski rasmlarni saqlab qolish
        $oldImages = $model->images;

        if ($model->load(Yii::$app->request->post())) {
            $model->updated_at = time();

            $model->imageFiles = UploadedFile::getInstances($model, 'imageFiles');

            if ($model->save()) {

                // Yangi rasmlar yuklangan bo'lsa
                if (!empty($model->imageFiles)) {

                    // Eski rasmlarni o'chirish (fayllar va DB dan)
                    foreach ($oldImages as $oldImage) {
                        // FileUploader orqali o'chirish
                        FileUploader::delete($oldImage->image);

                        // DB dan o'chirish
                        $oldImage->delete();
                    }

                    // Yangi rasmlarni yuklash
                    foreach ($model->imageFiles as $imageFile) {
                        // FileUploader orqali yuklash
                        $imagePath = FileUploader::upload($imageFile, 'posts');

                        if ($imagePath) {
                            $postImage = new PostImage();
                            $postImage->post_id = $model->id;
                            $postImage->image = $imagePath; // Masalan: posts/698030b441fdc.jpg
                            $postImage->save();
                        }
                    }

                    Yii::$app->session->setFlash('success', 'Post va rasmlar muvaffaqiyatli yangilandi');
                    return $this->redirect(['view', 'id' => $model->id]);

                } else {
                    // Yangi rasmlar yuklanmagan - eski rasmlar saqlanadi
                    Yii::$app->session->setFlash('success', 'Post muvaffaqiyatli yangilandi');
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            } else {
                Yii::$app->session->setFlash('error', 'Xatolik: ' . json_encode($model->errors));
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionView($id)
    {
        $model = Post::findOne($id);
        return $this->render('view', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $post = Post::findOne($id);

        if (!$post) {
            throw new \yii\web\NotFoundHttpException('Post topilmadi');
        }

        // Barcha rasmlarni o'chirish
        foreach ($post->images as $image) {
            FileUploader::delete($image->image);
            $image->delete(); // Database dan ham o'chirish
        }

        // Postni o'chirish
        $post->delete();

        Yii::$app->session->setFlash('success', 'Post muvaffaqiyatli o\'chirildi');
        return $this->redirect(['site/index']);
    }

    public function actionPostExport()
    {
        $posts = Post::find()->asArray()->all();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Posts');

        // Header
        $sheet->fromArray(['ID', 'User', 'Title', 'Content', 'Date'], null, 'A1');

        // Data
        $row = 2;
        foreach ($posts as $post) {
            $sheet->setCellValue('A' . $row, $post['id']);
            $sheet->setCellValue('B' . $row, $post['user_id']);
            $sheet->setCellValue('C' . $row, $post['title']);
            $sheet->setCellValue('D' . $row, $post['content']);
            $sheet->setCellValue('E' . $row, date('Y-m-d H:i:s', $post['created_at']));
            $row++;
        }

        // Temporary file yaratish
        $fileName = 'Posts_' . date('Y-m-d_H-i') . '.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), 'excel');

        $writer = new Xlsx($spreadsheet);
        $writer->save($tempFile);

        // Faylni yuborish
        return Yii::$app->response->sendFile($tempFile, $fileName, [
            'mimeType' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'inline' => false
        ])->on(Response::EVENT_AFTER_SEND, function ($event) use ($tempFile) {
            unlink($tempFile); // Temporary faylni o'chirish
        });
    }


}