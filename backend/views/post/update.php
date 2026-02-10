<?php
/**
 * @var \yii\db\ActiveRecord $model
 **/


use \yii\helpers\Html;
use yii\widgets\ActiveForm;

$form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]);
echo $form->field($model, 'title')->textInput();
echo $form->field($model, 'content')->textarea();
echo $form->field($model, 'imageFiles[]')->fileInput(['multiple' => true, 'accept' => 'image/*']);
echo Html::submitButton('Submit', ['class' => 'btn btn-primary']);
ActiveForm::end();
?>
