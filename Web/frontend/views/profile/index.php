<?php
use frontend\models\Faixa;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use frontend\models\Playlist;


/** @var yii\web\View $this */
/** @var frontend\models\Faixa $model */
/** @var frontend\models\FaixaSearch $searchModel */
/** @var yii\data\ActiveDataProvider  $dataProvider */
$this->title = 'Perfil';
// register module asset in view and store it to a variable
//CSS registers
//-------------------------------------------------------------
?>
    <!-- ##### Add Area Start ##### -->
    <div class="add-area mb-100">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="adds">
                        <a href="#"><img src="img/bg-img/add3.gif" alt=""></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ##### Add Area End ##### -->

    <div class="faixas-index">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-heading style-2">
                    <h2>Publicações</h2>
                </div>
            </div>
        </div>
        <div class="post-index">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'columns' => [
                    [
                        'attribute' => 'uploadFile',
                        'label' => 'Play',
                        'format' => 'raw',
                        'value' => function ($model) {
                            if (!empty($model->ficheiro)) {
                                $fileUrl = Url::to('@web/' . $model->ficheiro);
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
                        'headerOptions' => ['style' => 'width: 150px; text-align: center;'], // Uniform header width and alignment
                        'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'], // Content alignment
                    ],
                    [
                        'attribute' => 'titulo',
                        'filter' => false, // Disable filtering for this column
                        'headerOptions' => ['style' => 'width: 200px; text-align: center;'], // Uniform header width and alignment
                        'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'], // Content alignment
                    ],
                    [
                        'attribute' => 'nome_artista',
                        'value' => function ($model) {
                            if ($model->artista) {
                                return $model->ouvinte->nickname;
                            } elseif ($model->ouvinte) {
                                return $model->ouvinte->nickname;
                            }
                            return '(no artist or listener found)';
                        },
                        'label' => 'Nome Artista',
                        'headerOptions' => ['style' => 'width: 200px; text-align: center;'], // Uniform header width and alignment
                        'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'], // Content alignment
                    ],
                    [
                        'attribute' => 'duracao',
                        'filter' => false,
                        'headerOptions' => ['style' => 'width: 100px; text-align: center;'], // Uniform header width and alignment
                        'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'], // Content alignment
                    ],
                    [
                        'attribute' => 'formato',
                        'filter' => false,
                        'headerOptions' => ['style' => 'width: 100px; text-align: center;'], // Uniform header width and alignment
                        'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'], // Content alignment
                    ],
                    [
                        'attribute' => 'preco',
                        'filter' => false,
                        'headerOptions' => ['style' => 'width: 100px; text-align: center;'], // Uniform header width and alignment
                        'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'], // Content alignment
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{playlist} {cart} {edit} {remove}',
                        'header' => 'Ações',
                        'headerOptions' => ['style' => 'width: 250px; text-align: center;'], // Uniform header width and alignment
                        'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'], // Content alignment
                        'buttons' => [
                            'cart' => function ($url, $model, $key) {
                                return Html::a(
                                    '<i class="glyphicon glyphicon-shopping-cart"></i>',
                                    $url,
                                    [
                                        'title' => 'Add to Cart',
                                        'aria-label' => 'Add to Cart',
                                        'class' => 'btn btn-success', // Small green button
                                    ]
                                );
                            },
                            'playlist' => function ($url, $model, $key) {
                                $user = Yii::$app->user->id;
                                $playlistsExist = Playlist::find()->where(['user_id' => $user])->exists(); // Check if playlists exist

                                if ($playlistsExist) {
                                    // If playlists exist, link to the library (biblioteca)
                                    return Html::a(
                                        '<i class="glyphicon glyphicon-music"></i>',
                                        ['playlist/biblioteca', 'id_faixa' => $model->id],
                                        [
                                            'title' => 'Add to Playlist',
                                            'aria-label' => 'Add to Playlist',
                                            'class' => 'btn btn-info',
                                        ]
                                    );
                                } else {
                                    // If no playlists exist, link to the create playlist page
                                    return Html::a(
                                        '<i class="glyphicon glyphicon-music"></i>',
                                        ['playlist/create', 'id_faixa' => $model->id],
                                        [
                                            'title' => 'Create a Playlist',
                                            'aria-label' => 'Create Playlist',
                                            'class' => 'btn btn-warning',
                                        ]
                                    );
                                }
                            },

                            'edit' => function ($url, $model, $key) {
                                if ($model->id_artista === Yii::$app->user->id) {
                                    return Html::a(
                                        '<i class="glyphicon glyphicon-pencil"></i>',
                                        ['faixa/update', 'id' => $model->id],
                                        [
                                            'title' => 'Editar',
                                            'aria-label' => 'Edit',
                                            'class' => 'btn btn-primary', // Small blue button
                                        ]
                                    );
                                }
                            },
                            'remove' => function ($url, $model, $key) {
                                if ($model->id_artista === Yii::$app->user->id) {
                                    return Html::a(
                                        '<i class="glyphicon glyphicon-trash"></i>',
                                        ['faixa/delete', 'id' => $model->id],
                                        [
                                            'title' => 'Remover',
                                            'aria-label' => 'Remove',
                                            'class' => 'btn btn-danger', // Small red button
                                            'data-confirm' => 'Are you sure you want to remove this track?',
                                            'data-method' => 'post',
                                        ]
                                    );
                                }
                            },
                        ],
                    ],
                ],
            ]); ?>


        </div>
    </div>

<?php
//Javascript registers
//-------------------------------------------------------------
//<!-- jQuery-2.2.4 js -->
$this->registerJsFile(
    '@web/js/jquery/jquery-2.2.4.min.js'
);
//<!-- Popper js -->
$this->registerJsFile(
    '@web/js/bootstrap/popper.min.js'
);
//<!-- Bootstrap js -->
$this->registerJsFile(
    '@web/js/bootstrap/bootstrap.min.js'
);
//<!-- All Plugins js -->
$this->registerJsFile(
    '@web/js/plugins/plugins.js'
);
//<!-- Active js -->
$this->registerJsFile(
    '@web/js/active.js'
);

?>