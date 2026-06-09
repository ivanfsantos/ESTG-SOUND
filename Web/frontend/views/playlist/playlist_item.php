<?php
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use frontend\models\Playlist;
use frontend\models\Faixa;

/** @var yii\web\View $this */
/** @var frontend\models\Playlist $playlist */
/** @var yii\data\ActiveDataProvider $dataProvider */

?>

<div class="playlist-item-view">
    <!-- GridView to display tracks -->
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            // Audio Player
            [
                'attribute' => 'faixa.ficheiro',
                'label' => 'Play',
                'format' => 'raw',
                'value' => function ($model) {
                    if (!empty($model->faixa->ficheiro)) {
                        $fileUrl = Url::to('@web/' . $model->faixa->ficheiro);
                        return Html::tag('audio',
                            Html::tag('source', '', ['src' => $fileUrl]),
                            [
                                'controls' => true,
                                'class' => 'small-audio-player',
                            ]
                        );
                    }
                    return 'No file uploaded';
                },
                'headerOptions' => ['style' => 'width: 150px; text-align: center;'],
                'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'],
            ],
            [
                'attribute' => 'faixa.titulo',
                'headerOptions' => ['style' => 'text-align: center;'],
                'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'],
            ],
        ],
    ]); ?>
</div>
