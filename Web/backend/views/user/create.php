<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\Chapter $model */

$this->title = 'Create User';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="chapter-create">


   <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
