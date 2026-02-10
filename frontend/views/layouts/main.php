<?php

/** @var \yii\web\View $this */

/** @var string $content */

use common\widgets\Alert;
use frontend\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
    <!DOCTYPE html>
    <html lang="<?= Yii::$app->language ?>" class="h-100">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <?php $this->registerCsrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>
        <?php $this->head() ?>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    </head>
    <body class="d-flex flex-column h-100">
    <?php $this->beginBody() ?>

    <header>
        <?php
        NavBar::begin([
                'brandLabel' => Yii::t('app', 'Project'),
                'brandUrl' => Yii::$app->homeUrl,
                'options' => [
                        'class' => 'navbar navbar-expand-md navbar-dark bg-dark fixed-top',
                ],
        ]);
        $menuItems = [
                ['label' => Yii::t('app', 'Home'), 'url' => ['/site/index']],
                ['label' => Yii::t('app', 'About'), 'url' => ['/site/about']],
                ['label' => Yii::t('app', 'Contact'), 'url' => 'https://t.me/Anvarbek_Ergashev'],
        ];
        if (Yii::$app->user->isGuest) {
            $menuItems[] = ['label' => Yii::t('app', 'Signup'), 'url' => ['/site/signup']];
        }

        echo Nav::widget([
                'options' => ['class' => 'navbar-nav me-auto mb-2 mb-md-0'],
                'items' => $menuItems,
        ]);
        if (Yii::$app->user->isGuest) {
            echo Html::tag('div', Html::a(Yii::t('app', 'Login'), ['/site/login'], ['class' => ['btn btn-link login text-decoration-none']]), ['class' => ['d-flex']]);
        } else {
            echo Html::beginForm(['/site/logout'], 'post', ['class' => 'd-flex'])
                    . Html::submitButton(
                            '' . Yii::t('app', 'Logout') . ' (' . Yii::$app->user->identity->username . ')',
                            ['class' => 'btn btn-link logout text-decoration-none']
                    )
                    . Html::endForm();
        }
        ?>

        <!-- Manual dropdown til tanlash -->
        <!--        <ul class="navbar-nav">-->
        <!--            <li class="nav-item dropdown">-->
        <!--                <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button"-->
        <!--                   data-bs-toggle="dropdown" aria-expanded="false">-->
        <!--                    <i class="bi bi-globe"></i>-->
        <!--                    --><?php
        //                    echo Yii::$app->language == 'uz' ? 'O\'zbekcha' :
        //                            (Yii::$app->language == 'ru' ? 'Русский' : 'English');
        //                    ?>
        <!--                </a>-->
        <!--                <ul class="dropdown-menu" aria-labelledby="languageDropdown">-->
        <!--                    <li>-->
        <!--                        <a class="dropdown-item -->
        <?php //= Yii::$app->language == 'uz' ? 'active' : '' ?><!--"-->
        <!--                           href="-->
        <?php //= \yii\helpers\Url::to(['/site/change-language', 'lang' => 'uz']) ?><!--">-->
        <!--                            🇺🇿 O'zbekcha-->
        <!--                        </a>-->
        <!--                    </li>-->
        <!--                    <li>-->
        <!--                        <a class="dropdown-item -->
        <?php //= Yii::$app->language == 'ru' ? 'active' : '' ?><!--"-->
        <!--                           href="-->
        <?php //= \yii\helpers\Url::to(['/site/change-language', 'lang' => 'ru']) ?><!--">-->
        <!--                            🇷🇺 Русский-->
        <!--                        </a>-->
        <!--                    </li>-->
        <!--                    <li>-->
        <!--                        <a class="dropdown-item -->
        <?php //= Yii::$app->language == 'en' ? 'active' : '' ?><!--"-->
        <!--                           href="-->
        <?php //= \yii\helpers\Url::to(['/site/change-language', 'lang' => 'en']) ?><!--">-->
        <!--                            🇬🇧 English-->
        <!--                        </a>-->
        <!--                    </li>-->
        <!--                </ul>-->
        <!--            </li>-->
        <!--        </ul>-->

        <?php
        echo \common\widgets\LanguageSwitcher::widget();
        NavBar::end();
        ?>
    </header>

    </header>
    <main role="main" class="flex-shrink-0">
        <div class="container">
            <?= Breadcrumbs::widget([
                    'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
            ]) ?>
            <?= Alert::widget() ?>
            <?= $content ?>
        </div>
    </main>

    <footer class="footer mt-auto py-3 text-muted">
        <div class="container">
            <p class="float-start">&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></p>
            <p class="float-end"><?= Yii::powered() ?></p>
        </div>
    </footer>

    <?php $this->endBody() ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
<?php $this->endPage();
