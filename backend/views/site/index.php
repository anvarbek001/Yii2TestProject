<?php

/** @var yii\web\View $this
 * @var \common\models\Post $posts
 * @var \yii\data\Pagination $pagination
 * @var \common\models\Post $data
 * */

$this->title = 'My Yii Application';
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<div class="site-index">

    <?php
    $weatherMainMap = [
            'Clear' => 'Ochiq',
            'Clouds' => 'Bulutli',
            'Rain' => 'Yomg‘ir',
            'Fog' => 'Tuman',
            'Snow' => 'Qor',
            'Mist' => 'Tuman',
            'Smoke' => 'Tutun',
            'Haze' => 'Xiralashgan',
            'Drizzle' => 'Yengil yomg‘ir',
            'Thunderstorm' => 'Momaqaldiroq',
    ];

    $weatherDescMap = [
            'overcast clouds' => 'Qalin bulutli',
            'broken clouds' => 'Parcha bulutli',
            'scattered clouds' => 'Tarqoq bulutlar',
            'few clouds' => 'Kam bulutli',
            'light rain' => 'Yengil yomg‘ir',
            'moderate rain' => 'O‘rtacha yomg‘ir',
            'heavy intensity rain' => 'Kuchli yomg‘ir',
    ];
    ?>

    <?php
    $mainEn = $data['weather'][0]['main'] ?? '';
    $descEn = $data['weather'][0]['description'] ?? '';

    $mainUz = $weatherMainMap[$mainEn] ?? $mainEn;
    $descUz = $weatherDescMap[$descEn] ?? $descEn;
    ?>

    <div class="jumbotron text-center bg-transparent">
        <div>
            <h3><?= $data['name'] ?? '' ?></h3>
            <p>
                Harorat: <?= isset($data['main']['temp']) ? ($data['main']['temp'] - 273.15) : '' ?> °C |
                His
                qilinadi: <?= isset($data['main']['feels_like']) ? ($data['main']['feels_like'] - 273.15) : '' ?> °C |
                Namlik: <?= $data['main']['humidity'] ?? '' ?> % |
                Bosim: <?= $data['main']['pressure'] ?? '' ?> hPa |

                Shamol: <?= $data['wind']['speed'] ?? '' ?> m/s |

                Holat: <b><?= $mainUz ?></b> — <?= $descUz ?>
            </p>
        </div>
        <h1 class="display-4">Posts All!</h1>

        <?= \yii\helpers\Html::a('AddPost', ['post/index'], ['class' => 'btn btn-success']) ?>
        <?= \yii\helpers\Html::a('Excel Export', ['post/post-export'], ['class' => 'btn btn-success', 'target' => '_self']) ?>
        <p class="lead">You have successfully created your Yii-powered application.</p>

        <p><a class="btn btn-lg btn-success" href="https://www.yiiframework.com">Get started with Yii</a></p>
    </div>

    <div class="body-content">
        <div class="row">
            <div class="col">
                <h2>Posts</h2>
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Post title</th>
                        <th>Post comment</th>
                        <th>Show</th>
                        <th>Date</th>
                        <th>Amallar</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($posts as $index => $post): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= $post->title ?></td>
                            <td><?= $post->content ?></td>
                            <td><?= \yii\helpers\Html::a(
                                        '<i class="bi bi-eye"></i>',
                                        ['post/view', 'id' => $post->id],
                                        ['title' => 'Ko‘rish', 'encode' => false]
                                ) ?>

                            </td>
                            <td><?= Yii::$app->formatter->asDatetime($post->created_at, 'php:d.m.Y') ?></td>
                            <td>
                                <?php if (Yii::$app->user->id == $post->user_id): ?>
                                    <?= \yii\helpers\Html::a('edit', ['post/update', 'id' => $post->id], ['class' => 'btn btn-warning']) ?>
                                    <?= \yii\helpers\Html::a('delete', ['post/delete', 'id' => $post->id], ['class' => 'btn btn-danger', 'data' => [
                                            'confirm' => "O'chirishni istaysizmi?",
                                            'method' => 'post',
                                    ]]) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php
        echo \yii\widgets\LinkPager::widget([
                'pagination' => $pagination,
                'options' => ['class' => 'pagination justify-content-center'],
                'linkOptions' => ['class' => 'page-link'],
                'pageCssClass' => 'page-item',
                'activePageCssClass' => 'active',
                'disabledPageCssClass' => 'disabled',
        ]);

        ?>

    </div>
</div>
