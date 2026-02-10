<?php
/** @var yii\web\View $this
 * @var \common\models\Post $post
 * @var \yii\db\ActiveRecord $commentModel
 * */

?>
<?php
$this->title = $post->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Posts'), 'url' => ['site/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<div class="container">
    <div class="row">
        <div class="col d-flex justify-content-center">
            <div class="card" style="width: 50rem; padding: 10px;">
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
                                    <img src="<?= \common\components\FileUploader::getUrl($image->image) ?>"
                                         class="d-block w-100"
                                         style="height: 28rem; object-fit: cover;"
                                         alt="Image <?= $index + 1 ?>">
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
                    <div>
                        <h5 class="card-title"><?= $post->title ?></h5>
                        <div class="d-flex justify-content-around align-items-center gap-2">
                            <p class="card-text"><?= $post->content ?></p>
                            <p class="card-text">
                                <?= Yii::t('app', 'Created') ?>
                                : <?= Yii::$app->formatter->asDatetime($post->created_at, 'php:d.m.Y') ?></p>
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

                            <div class="d-flex align-items-center">
                                <?php
                                $userLike = $post->userLike;
                                $isLiked = $userLike && $userLike->type === 1;
                                $isDisliked = $userLike && $userLike->type === 0;
                                ?>
                                <button type="button"
                                        style="border:none; background:transparent; font-size: 2rem;"
                                        class="<?= $isLiked ? 'text-success' : '' ?>"
                                        onclick="likePost(this, <?= $post->id ?>)" id="like">
                                    <i class="bi bi-hand-thumbs-up"></i>
                                </button>
                                <button type="button"
                                        style="border:none; background:transparent; font-size: 2rem;"
                                        class="<?= $isDisliked ? 'text-danger' : '' ?>"
                                        onclick="dislikePost(this, <?= $post->id ?>)">
                                    <i class="bi bi-hand-thumbs-down"></i>
                                </button>
                            </div>

                            <style>
                                .up_like {
                                    color: green;
                                }

                                .dis_like {
                                    color: red;
                                }
                            </style>
                        </div>
                        <div>
                            <strong><?= Yii::t('app', 'Comments') ?>:</strong>
                            <?php if (!empty($post->comments)): ?>
                                <?php foreach ($post->comments as $comment): ?>
                                    <?php if ($comment->status == 1): ?>
                                        <div>
                                            <small class="text-primary" style="font-size: 10px;">
                                                <strong><?= \yii\helpers\Html::encode($comment->user->username ?? 'Anonim') ?>
                                                    (<?= Yii::t('app', 'Added Comment') ?>
                                                    : <?= Yii::$app->formatter->asDatetime($comment->user->created_at, 'php:d.m.Y') ?>
                                                    )</strong>
                                            </small>
                                            <div class="d-flex gap-2">
                                                <p style="font-weight: 400; margin-bottom: 5px;">
                                                    <?= \yii\helpers\Html::encode($comment->text) ?>
                                                </p>
                                                <?php if (!Yii::$app->user->isGuest && $comment->user_id == Yii::$app->user->id): ?>
                                                    <button style="background-color: transparent; border: none;outline: none; color:green;"
                                                            data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                        <i class="bi bi-pen"></i>
                                                    </button>
                                                    <?= \yii\helpers\Html::a(
                                                            '<i class="bi bi-trash"></i>',
                                                            ['show/delete', 'id' => $comment->id],
                                                            [
                                                                    'style' => 'color:red;',
                                                                    'data' => [
                                                                            'confirm' => 'Commentni o\'chirmoqchimisiz?',
                                                                            'method'
                                                                            => 'post',
                                                                    ],
                                                                    'encode' => false,
                                                            ]
                                                    ) ?>
                                                <?php endif; ?>

                                                <!-- Modal -->
                                                <div class="modal fade" id="exampleModal" tabindex="-1"
                                                     aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h4 class="modal-title fs-5" id="exampleModalLabel">
                                                                    Izohni tahrirlash</h4>
                                                                <button type="button" class="btn-close btn-sm"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                            </div>
                                                            <?php $form = \yii\widgets\ActiveForm::begin([
                                                                    'action' => ['show/update', 'id' => $comment->id],
                                                                    'method' => 'post',
                                                            ]) ?>
                                                            <div class="modal-body">

                                                                <?= $form->field($comment, 'text')->textInput(['class' => 'form-control comment-input', 'name' => 'comment'])->label(false) ?>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button"
                                                                        class="btn btn-secondary btn-sm"
                                                                        data-bs-dismiss="modal">Orqaga
                                                                </button>
                                                                <?= \yii\helpers\Html::submitButton('Saqlash', ['class' => 'btn btn-primary btn-sm']) ?>
                                                            </div>
                                                            <?php \yii\widgets\ActiveForm::end() ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted"><?= Yii::t('app', 'No Comments') ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class=" d-flex gap-2">
                        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
                            function likePost(btn, postId) {
                                const card = btn.closest('.card-body');
                                const up = card.querySelector('.bi-hand-thumbs-up');
                                const down = card.querySelector('.bi-hand-thumbs-down');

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
                                        console.log(data);
                                        if (data.success) {
                                            up.classList.toggle('up_like');
                                            down.classList.remove('dis_like');
                                        } else {
                                            console.error('Xatolik:', data.error);
                                            alert(data.error || 'Xatolik yuz berdi');
                                        }
                                    })
                                    .catch(err => {
                                        console.error('Fetch xatolik:', err);
                                    });
                            }

                            function dislikePost(btn, postId) {
                                const card = btn.closest('.card-body');
                                const up = card.querySelector('.bi-hand-thumbs-up');
                                const down = card.querySelector('.bi-hand-thumbs-down');

                                const userId = <?= Yii::$app->user->id ?? 'null' ?>;

                                if (userId === null) {
                                    const loginUrl = '<?= \yii\helpers\Url::to(['/site/login']) ?>';
                                    const popover = new bootstrap.Popover(down, {
                                        content: `<?= Yii::t('app', 'Before') ?> <a href="${loginUrl}" class="btn btn-outline-primary"><?= Yii::t('app', 'Login') ?></a>`,
                                        html: true,
                                        trigger: 'manual',
                                        placement: 'top'
                                    });
                                    popover.show();
                                    setTimeout(() => popover.hide(), 3000);
                                    return;
                                }

                                const csrfToken = '<?= Yii::$app->request->csrfToken ?>';

                                // AJAX so'rov qo'shildi
                                fetch('<?= \yii\helpers\Url::to(['like/index']) ?>', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/x-www-form-urlencoded',
                                        'X-CSRF-Token': csrfToken,
                                        'X-Requested-With': 'XMLHttpRequest'
                                    },
                                    body: '_csrf=' + encodeURIComponent(csrfToken)
                                        + '&postId=' + encodeURIComponent(postId)
                                        + '&type=0'  // dislike uchun type=0
                                })
                                    .then(r => r.json())
                                    .then(data => {
                                        console.log(data);
                                        if (data.success) {
                                            down.classList.toggle('dis_like');
                                            up.classList.remove('up_like');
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>