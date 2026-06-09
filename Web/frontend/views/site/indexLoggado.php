
<?php

use frontend\models\Faixa;
use frontend\models\Playlist;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;


/** @var yii\web\View $this */
/** @var frontend\models\Faixa $model */
/** @var frontend\models\Playlist $playlist */
/** @var frontend\models\FaixaSearch $searchModel */
/** @var yii\data\ActiveDataProvider  $dataProvider */
/** @var frontend\models\FaixaCreateForm $upload */




$this->title = 'Home Page';
// register module asset in view and store it to a variable
//CSS registers
//-------------------------------------------------------------
?>





<!-- ##### Hero Area Start ##### -->

<section class="hero-area">
    <div class="hero-slides owl-carousel">
        <!-- Single Hero Slide -->
        <div class="single-hero-slide d-flex align-items-center justify-content-center">
            <!-- Slide Img -->
            <div class="slide-img bg-img" style="background-image: url('img/bg-img/BGtravis.jpg');"></div>
            <!-- Slide Content -->
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="hero-slides-content text-center">
                            <h2 data-animation="fadeInUp" data-delay="300ms">ESTG SOUND <span>ESTG SOUND</span></h2>
                            <?php echo Html::a('Ver Playlists' . Html::tag('i',Html::encode(""), ['class' => 'fa fa-angle-double-right']),['/playlist/biblioteca'],
                                ['class' => ['btn btn-link login oneMusic-btn mt-50'],
                                    'data-animation' => 'fadeInUp',
                                    'data-delay' => '500ms']

                            );
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Single Hero Slide -->
        <div class="single-hero-slide d-flex align-items-center justify-content-center">
            <!-- Slide Img -->
            <div class="slide-img bg-img" style="background-image: url(img/bg-img/BGpopsmoke.jpg);"></div>
            <!-- Slide Content -->
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="hero-slides-content text-center">
                            <h2 data-animation="fadeInUp" data-delay="300ms">ESTG SOUND <span>ESTG SOUND</span></h2>
                            <?php echo Html::a('Ver Playlists' . Html::tag('i',Html::encode(""), ['class' => 'fa fa-angle-double-right']),['/playlist/biblioteca'],
                                ['class' => ['btn btn-link login oneMusic-btn mt-50'],
                                    'data-animation' => 'fadeInUp',
                                    'data-delay' => '500ms']

                            );
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<br>
<br>
<br>
<!-- ##### Hero Area End ##### -->
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-heading style-2">
                    <h2>Recentes</h2>
                </div>
            </div>
        </div>



<div class="faixas-index">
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
                    'headerOptions' => ['style' => 'width: 150px; text-align: center;'], // Uniform width
                    'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'], // Center-align
                ],
                [
                    'attribute' => 'titulo',
                    'filter' => false,
                    'headerOptions' => ['style' => 'width: 150px; text-align: center;'], // Uniform width
                    'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'], // Center-align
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
                    'headerOptions' => ['style' => 'width: 200px; text-align: center;'], // Uniform width
                    'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'], // Center-align
                ],
                [
                    'attribute' => 'duracao',
                    'filter' => false,
                    'headerOptions' => ['style' => 'width: 100px; text-align: center;'], // Uniform width
                    'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'], // Center-align
                ],
                [
                    'attribute' => 'formato',
                    'filter' => false,
                    'headerOptions' => ['style' => 'width: 100px; text-align: center;'], // Uniform width
                    'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'], // Center-align
                ],
                [
                    'attribute' => 'preco',
                    'filter' => false,
                    'headerOptions' => ['style' => 'width: 100px; text-align: center;'], // Uniform width
                    'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'], // Center-align
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{visit} {playlist} {cart}',
                    'header' => 'Ações',
                    'headerOptions' => ['style' => 'width: 200px; text-align: center;'], // Uniform width
                    'contentOptions' => ['style' => 'text-align: center; vertical-align: middle;'], // Center-align
                    'buttons' => [
                        'cart' => function ($url, $model, $key) {
                            return Html::a(
                                '<i class="glyphicon glyphicon-shopping-cart"></i>',
                                $url,
                                [
                                    'title' => 'Adicionar ao Carrinho',
                                    'aria-label' => 'Add to Cart',
                                    'class' => 'btn btn-success',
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

                        'visit' => function ($url, $model, $key) {
                            return Html::a(
                                '<i class="glyphicon glyphicon-user"></i>',
                                ['profile/index', 'id' => $model->artista->id],
                                [
                                    'title' => 'Ver Perfil',
                                    'aria-label' => 'View Profile',
                                    'class' => 'btn btn-primary',
                                ]
                            );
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