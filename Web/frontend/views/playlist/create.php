<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\Playlist $model */

$this->params['breadcrumbs'][] = ['label' => 'Playlist', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<div class="playlists-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
