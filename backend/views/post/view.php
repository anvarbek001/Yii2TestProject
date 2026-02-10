<?php
/** @var yii\web\View $this */

/** @var \common\models\Post $model */

use yii\helpers\Html;

$this->title = $model->title;
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
    .post-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-top: 30px;
    }

    .post-image img {
        width: 100%;
        max-height: 350px;
        object-fit: cover;
    }

    .post-body {
        padding: 24px;
    }

    .post-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 15px;
        color: #212529;
    }

    .post-text {
        font-size: 16px;
        line-height: 1.7;
        color: #495057;
        margin-bottom: 25px;
    }

    .post-actions {
        display: flex;
        gap: 10px;
    }

</style>

<div class="site-index">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="post-card">
                <!-- Image -->
                <?php if ($model->images && count($model->images) > 0): ?>

                    <?php if (!empty($model->images)): ?>
                        <div id="carousel-<?= $model->id ?>" class="carousel slide">
                            <div class="carousel-indicators">
                                <?php foreach ($model->images as $index => $image): ?>
                                    <button type="button"
                                            data-bs-target="#carousel-<?= $model->id ?>"
                                            data-bs-slide-to="<?= $index ?>"
                                            class="<?= $index === 0 ? 'active' : '' ?>"
                                            aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                                            aria-label="Slide <?= $index + 1 ?>"></button>
                                <?php endforeach; ?>
                            </div>
                            <div class="carousel-inner">
                                <?php foreach ($model->images as $index => $image): ?>
                                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                        <img src="<?= \common\components\FileUploader::getUrl($image->image) ?>"
                                             class="d-block w-100"
                                             style="height: 28rem; object-fit: cover;"
                                             alt="Image <?= $index + 1 ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carousel-<?= $model->id ?>" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button"
                                    data-bs-target="#carousel-<?= $model->id ?>" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    <?php else: ?>
                        <img class="card-img-top" style="height: 12rem; object-fit: cover;"
                             src="/images/no-image.jpg"
                             alt="No image">
                    <?php endif; ?>
                <?php else: ?>
                    <div class="post-image">
                        <img src="/images/no-image.png" class="d-block w-100" style="height: 350px; object-fit: cover;"
                             alt="No image">
                    </div>
                <?php endif; ?>

                <!-- Content -->
                <div class="post-body">
                    <h2 class="post-title"><?= Html::encode($model->title) ?></h2>

                    <p class="post-text">
                        <?= nl2br(Html::encode($model->content)) ?>
                    </p>

                    <div class="post-actions">
                        <?= Html::a(
                                '<i class="bi bi-arrow-left"></i> Back',
                                ['site/index'],
                                ['class' => 'btn btn-outline-secondary btn-sm', 'encode' => false]
                        ) ?>

                        <?php if (!Yii::$app->user->isGuest && Yii::$app->user->id == $model->user_id): ?>
                            <?= Html::a(
                                    '<i class="bi bi-pencil"></i> Edit',
                                    ['post/update', 'id' => $model->id],
                                    ['class' => 'btn btn-warning btn-sm', 'encode' => false]
                            ) ?>

                            <?= Html::a(
                                    '<i class="bi bi-trash"></i> Delete',
                                    ['post/delete', 'id' => $model->id],
                                    [
                                            'class' => 'btn btn-danger btn-sm',
                                            'encode' => false,
                                            'data' => [
                                                    'confirm' => "O‘chirishni istaysizmi?",
                                                    'method' => 'post',
                                            ],
                                    ]
                            ) ?>
                        <?php endif; ?>
                    </div>
                    <div class="container mt-3">
                        <table class="table table-bordered text-center">
                            <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Comment</th>
                                <th>Status</th>
                                <th>Confirm</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($model->comments as $comment): ?>
                                <tr>
                                    <td>
                                        <?= $comment->id ?>
                                    </td>
                                    <td>
                                        <?= $comment->text ?>
                                    </td>
                                    <td>
                                        <?php if ($comment->status == 0): ?>
                                            Tasdiqlanmagan
                                        <?php elseif ($comment->status == 1): ?>
                                            Tasdiqlangan
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($comment->status == 0): ?>
                                            <?= Html::a('Tasdiqlash', ['post/status', 'id' => $comment->id], ['class' => 'btn btn-success btn-sm']) ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
