<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\Faixa $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="faixas-form">
    <div class="container">

        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'uploadFile')->fileInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'titulo')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'duracao')->input('time') ?>
        <?= $form->field($model, 'formato')->dropDownList(['.wav' => '.wav', '.flac'=> '.flac', '.mp3'=> '.mp3']) ?>
        <?= $form->field($model, 'preco')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
    </div>
</div>
