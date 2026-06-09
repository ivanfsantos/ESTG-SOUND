<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\SignupForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Registo';
$this->params['breadcrumbs'][] = $this->title;
?>
<br>
<br>
<br>
<div class="site-signup">
    <!-- Usando o container do Bootstrap para centralizar -->
    <div class="container">
        <div class="signup-container">
            <h1 class="text-center"><?= Html::encode($this->title) ?></h1>

            <p class="text-center">Preencha os seguintes campos:</p>

            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>

                    <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>

                    <?= $form->field($model, 'email') ?>

                    <?= $form->field($model, 'password')->passwordInput() ?>

                    <?= $form->field($model, 'nickname')->textInput(['autofocus' => true]) ?>

                    <?= $form->field($model, 'role')->radioList(
                        ['ouvinte' => 'Ouvinte', 'artista' => 'Artista'],
                        ['itemOptions' => ['class'=>'role-radio']]
                    ) ?>

                    <div class="form-group">
                        <?= Html::submitButton('Signup', ['class' => 'btn btn-primary', 'name' => 'signup-button']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
