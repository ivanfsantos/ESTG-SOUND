<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\Faixa $model */

$this->params['breadcrumbs'][] = ['label' => 'Faixa', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="faixas-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
