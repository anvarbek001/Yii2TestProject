<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = Yii::t('app', 'About');
$this->params['breadcrumbs'][] = $this->title;
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<div class="site-about">
    <div class="site-about container my-5">

        <div class="text-center mb-5">
            <h1 class="fw-bold"><?= $this->title ?></h1>
            <p class="text-muted"><?= Yii::t('app', 'More about') ?></p>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h3 class="mb-3"><?= Yii::t('app', 'About') ?></h3>
                <p>
                    <?= Yii::t('app', 'Our main goal') ?>
                </p>
                <p>
                    Bugungi raqamli dunyoda vaqt va aniqlik juda muhim. Shu sababli, biz foydalanuvchilarga
                    o‘z ma’lumotlarini boshqarish, kontent bilan ishlash va kerakli funksiyalardan
                    maksimal darajada samarali foydalanish imkonini beradigan tizim yaratishga intildik.
                </p>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h3 class="mb-3"><?= Yii::t('app', 'Our goal') ?></h3>
                <p>
                    Asosiy maqsadimiz — foydalanuvchilarga ishonchli, xavfsiz va tezkor veb-xizmatni
                    taqdim et acknowledging. Biz har bir detalga e’tibor berib, tizimning ishlash tezligi,
                    ma’lumotlar xavfsizligi va foydalanuvchi tajribasini doimiy ravishda yaxshilab boramiz.
                </p>
                <p>
                    Loyiha orqali zamonaviy texnologiyalarni o‘rganish, amaliy tajriba orttirish va
                    real muammolarga samarali yechimlar taklif qilishni ham ko‘zda tutamiz.
                </p>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h3 class="mb-3">Nega aynan biz?</h3>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Zamonaviy va ishonchli texnologiyalar</li>
                    <li class="list-group-item">Yii2 framework asosida qurilgan mustahkam tizim</li>
                    <li class="list-group-item">Xavfsizlikka alohida e’tibor</li>
                    <li class="list-group-item">Toza va tushunarli kod arxitekturasi</li>
                    <li class="list-group-item">Kengaytirish va rivojlantirish uchun qulay tuzilma</li>
                </ul>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="mb-3">Kelajak rejalari</h3>
                <p>
                    Kelajakda platformaga yangi funksiyalar qo‘shish, dizaynni yanada takomillashtirish
                    hamda foydalanuvchilarga yanada keng imkoniyatlar yaratish rejalashtirilgan.
                </p>
                <p>
                    Biz doimo rivojlanish tarafdorimiz va texnologiyalar bilan birga o‘sib borishni
                    maqsad qilganmiz.
                </p>
            </div>
        </div>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
