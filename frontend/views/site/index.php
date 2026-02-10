<?php

/** @var yii\web\View $this
 * @var \common\models\Post $posts
 * @var \yii\db\ActiveRecord $commentModel
 * */

$this->title = 'Asosiy';
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=send"/>

<div class="site-index">
    <div class="p-5 mb-4 bg-transparent rounded-3">
        <div class="container-fluid py-5 text-center">
            <h1 class="display-4"><?= Yii::t('app', 'Posts') ?>!</h1>
        </div>
    </div>
    <div class="body-content">

        <div class="row">
            <?php foreach ($posts as $post): ?>
                <div class="col-lg-3 mb-3">
                    <div class="card" style="width: 18rem;">
                        <?php if (!empty($post->images)): ?>
                            <div id="carousel-<?= $post->id ?>" class="carousel slide">
                                <div class="carousel-indicators">
                                    <?php foreach ($post->images as $index => $image): ?>
                                        <button type="button"
                                                data-bs-target="#carousel-<?= $post->id ?>"
                                                data-bs-slide-to="<?= $index ?>"
                                                class="<?= $index === 0 ? 'active' : '' ?>"
                                                aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                                                aria-label="Slide <?= $index + 1 ?>"></button>
                                    <?php endforeach; ?>
                                </div>
                                <div class="carousel-inner">
                                    <?php foreach ($post->images as $index => $image): ?>
                                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                            <a href="<?= \yii\helpers\Url::to(['/show/index', 'id' => $post->id]) ?>">
                                                <img src="<?= \common\components\FileUploader::getUrl($image->image) ?>"
                                                     class="d-block w-100"
                                                     style="height: 12rem; object-fit: cover;"
                                                     alt="Image <?= $index + 1 ?>">
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <button class="carousel-control-prev" type="button"
                                        data-bs-target="#carousel-<?= $post->id ?>" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                        data-bs-target="#carousel-<?= $post->id ?>" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        <?php else: ?>
                            <img class="card-img-top" style="height: 12rem; object-fit: cover;"
                                 src="/images/no-image.jpg"
                                 alt="No image">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= $post->title ?></h5>
                            <p class="card-text"><?= $post->content ?></p>
                            <p class="card-text">
                                <?= Yii::t('app', 'Created') ?>
                                : <?= Yii::$app->formatter->asDatetime($post->created_at, 'php:d.m.Y') ?></p>
                            <div class="d-flex">
                                <div>
                                    <?php
                                    $userLike = $post->userLike;
                                    $type = $userLike->type ?? null;
                                    $isLiked = $userLike && $userLike->type === 1;
                                    $isDisliked = $userLike && $userLike->type === 0;
                                    ?>
                                    <button type="button"
                                            style="border:none; background:transparent;"
                                            class="<?= $isLiked ? 'up_like' : '' ?>"
                                            onclick="likePost(this, <?= $post->id ?>,<?= $type === null ? 'null' : $type ?>)"
                                            id="like">
                                        <i class="bi bi-hand-thumbs-up js-like-icon"></i>
                                    </button>
                                    <span class="like-count"><?= $post->likeCountValue ?></span>
                                </div>
                                <div>
                                    <button type="button"
                                            style="border:none; background:transparent;"
                                            class="<?= $isDisliked ? 'dis_like' : '' ?>"
                                            onclick="dislikePost(this, <?= $post->id ?>,<?= $type === null ? 'null' : $type ?>)">
                                        <i class="bi bi-hand-thumbs-down js-dislike-icon"></i>
                                    </button>
                                    <span class="dislike-count"><?= $post->dislikeCountValue ?></span>
                                </div>

                                <style>
                                    .up_like {
                                        color: green;
                                    }

                                    .done {
                                        color: black;
                                    }

                                    .dis_like {
                                        color: red;
                                    }
                                </style>
                            </div>
                            <div>
                                <?php $form = \yii\widgets\ActiveForm::begin([
                                        'action' => ['site/store'],
                                        'method' => 'post',
                                ]); ?>

                                <div class="d-flex align-items-start">
                                    <div class="flex-grow-1">
                                        <?= $form->field($commentModel, 'text', [
                                                'options' => ['class' => 'm-0'],
                                                'errorOptions' => ['class' => 'invalid-feedback d-block']
                                        ])->textInput([
                                                'placeholder' => Yii::t('app', 'Add Comment'),
                                                'class' => 'comment-input form-control',
                                                'data-post-id' => $post->id
                                        ])->label(false) ?>
                                    </div>

                                    <?php if (!Yii::$app->user->isGuest): ?>
                                        <button type="submit" class="btn btn-primary btn-sm align-self-start">
                                            <i class="bi bi-send"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                                <?php \yii\widgets\ActiveForm::end(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            const userId = <?= Yii::$app->user->id ?? 'null' ?>;
            const loginUrl = '<?= \yii\helpers\Url::to(['/site/login']) ?>';

            const commentInputs = document.querySelectorAll('.comment-input');

            commentInputs.forEach(input => {
                input.addEventListener('focus', function (e) {
                    if (userId === null) {
                        const existingPopover = bootstrap.Popover.getInstance(this);
                        if (existingPopover) {
                            existingPopover.dispose();
                        }

                        const popover = new bootstrap.Popover(this, {
                            content: `<?= Yii::t('app', 'Before') ?> <a href="${loginUrl}" class="btn btn-outline-primary btn-sm"><?= Yii::t('app', 'Login') ?></a>`,
                            html: true,
                            trigger: 'manual',
                            placement: 'top'
                        });
                        popover.show();

                        this.addEventListener('blur', () => {
                            setTimeout(() => {
                                popover.hide();
                                popover.dispose();
                            }, 4000);
                        }, {once: true});
                        this.blur();
                    }
                });
            });
        </script>
        <script>
            function likePost(btn, postId, likeType) {
                const card = btn.closest('.card-body');
                const up = card.querySelector('.js-like-icon');
                const down = card.querySelector('.js-dislike-icon');
                const likeCount = card.querySelector('.like-count')
                const disLikeCount = card.querySelector('.dislike-count')

                const userId = <?= Yii::$app->user->id ?? 'null' ?>;

                if (userId === null) {
                    const loginUrl = '<?= \yii\helpers\Url::to(['/site/login']) ?>';
                    const popover = new bootstrap.Popover(up, {
                        content: `<?= Yii::t('app', 'Before') ?> <a href="${loginUrl}" class="btn btn-outline-primary btn-sm"><?= Yii::t('app', 'Login') ?></a>`,
                        html: true,
                        trigger: 'manual',
                        placement: 'top'
                    });
                    popover.show();
                    setTimeout(() => popover.hide(), 3000);
                    return;
                }
                const csrfToken = '<?= Yii::$app->request->csrfToken ?>';


                fetch('<?= \yii\helpers\Url::to(['like/index']) ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-Token': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: '_csrf=' + encodeURIComponent(csrfToken)
                        + '&postId=' + encodeURIComponent(postId)
                        + '&type=1'
                })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            up.classList.toggle('up_like');
                            down.classList.remove('dis_like')
                            likeCount.textContent = data.likeCount;
                            disLikeCount.textContent = data.disLikeCount;
                        } else {
                            console.error('Xatolik:', data.error);
                            alert(data.error || 'Xatolik yuz berdi');
                        }
                    })
                    .catch(err => {
                        console.error('Fetch xatolik:', err);
                    });
            }

            function dislikePost(btn, postId, likeType) {
                const card = btn.closest('.card-body');
                const up = card.querySelector('.js-like-icon');
                const down = card.querySelector('.js-dislike-icon');
                const likeCount = card.querySelector('.like-count')
                const disLikeCount = card.querySelector('.dislike-count')


                const userId = <?= Yii::$app->user->id ?? 'null' ?>;

                if (userId === null) {
                    const loginUrl = '<?= \yii\helpers\Url::to(['/site/login']) ?>';
                    const popover = new bootstrap.Popover(down, {
                        content: `<?= Yii::t('app', 'Before') ?> <a href="${loginUrl}" class="btn btn-outline-primary btn-sm"><?= Yii::t('app', 'Login') ?></a>`,
                        html: true,
                        trigger: 'manual',
                        placement: 'top'
                    });
                    popover.show();
                    setTimeout(() => popover.hide(), 3000); // 3 soniya qiling, 2 soniya oz
                    return;
                }

                const csrfToken = '<?= Yii::$app->request->csrfToken ?>';

                fetch('<?= \yii\helpers\Url::to(['like/index']) ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-Token': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: '_csrf=' + encodeURIComponent(csrfToken)
                        + '&postId=' + encodeURIComponent(postId)
                        + '&type=0'
                })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            down.classList.toggle('dis_like');
                            up.classList.remove('up_like');
                            likeCount.textContent = data.likeCount
                            disLikeCount.textContent = data.disLikeCount;
                        } else {
                            console.error('Xatolik:', data.error);
                            alert(data.error || 'Xatolik yuz berdi');
                        }
                    })
                    .catch(err => {
                        console.error('Fetch xatolik:', err);
                    });
            }
        </script>

        <script>
            const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
            const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl))
        </script>
    </div>
</div>



