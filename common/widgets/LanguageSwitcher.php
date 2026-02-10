<?php

namespace common\widgets;

use http\Url;
use yii\base\Widget;
use yii\helpers\Html;

class LanguageSwitcher extends Widget
{
    public $languages = ['uz', 'ru', 'en'];

    public $labels = [
        'uz' => '🇺🇿 O\'zbekcha',
        'ru' => '🇷🇺 Русский',
        'en' => '🇬🇧 English',
    ];

    public function run()
    {
        $currentLang = \Yii::$app->language;

        $currentLabel = $this->labels[$currentLang] ?? 'Language';

        $html = '<ul class="navbar-nav">';
        $html .= '<li class="nav-item dropdown">';
        $html .= Html::a(
            '<i class="bi bi-globe"></i> ' . $currentLabel,
            '#',
            [
                'class' => 'nav-link dropdown-toggle',
                'id' => 'languageDropdown',
                'role' => 'button',
                'data-bs-toggle' => 'dropdown',
                'aria-expanded' => 'false',
                'encode' => false
            ]
        );

        $html .= '<ul class="dropdown-menu" aria-labelledby="languageDropdown">';

        foreach ($this->languages as $lang) {
            $activeClass = ($currentLang == $lang) ? 'active' : '';
            $html .= '<li>';
            $html .= Html::a(
                $this->labels[$lang],
                \yii\helpers\Url::to(['/site/change-language', 'lang' => $lang]),
                ['class' => "dropdown-item $activeClass"]
            );
            $html .= '</li>';
        }

        $html .= '</ul>';
        $html .= '</li>';
        $html .= '</ul>';

        return $html;
    }
}