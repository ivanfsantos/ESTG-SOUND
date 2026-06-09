<?php
/** @var yii\web\View $this */


$this->title = 'Biblioteca';


use yii\helpers\Html;
use yii\widgets\ActiveForm;

// register module asset in view and store it to a variable
//CSS registers
//-------------------------------------------------------------
?>
<!-- ##### Breadcumb Area Start ##### -->
<section class="breadcumb-area bg-img bg-overlay" style="background-image: url(img/bg-img/breadcumb3.jpg);">
    <div class="bradcumbContent">
        <h2>Playlists</h2>
    </div>
</section>
<!-- ##### Breadcumb Area End ##### -->

<!-- ##### Album Catagory Area Start ##### -->
<section class="album-catagory section-padding-100-0">
    <div class="container">

    </div>
</section>



<div class="oneMusic-buy-now-area mb-100">
    <div class="container">
        <p>
            <?= Html::a('Create Playlist', ['create'], ['class' => 'btn btn-warning']) ?>
            <br>
            <br>
            <br>
        </p>

        <div class="row">
            <!-- Single Album Area -->
            <?php foreach ($playlists as $playlist): ?>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="single-album-area">
                        <div class="album-thumb">
                            <!-- Replace with dynamic image for playlist thumbnail, if any -->
                            <img src="img/bg-img/b1.jpg" alt="">

                            <div class="play-icon">
                                <!-- Add a link that directs to the playlist details page -->
                                <?= Html::a('<span class="icon-play-button"></span>', ['/playlist/playlist_item', 'id' => $playlist->id], ['class' => 'video--play--btn']) ?>
                            </div>
                        </div>
                        <div class="album-info">
                            <a href="">
                                <!-- Display the playlist title -->
                                <h5><?= Html::encode($playlist->titulo) ?></h5>
                            </a>

                            <?php $form = ActiveForm::begin([
                                'method' => 'post',
                                'action' => ['playlist/delete', 'id' =>$playlist->id],
                            ]); ?>
                            <input type="hidden" name="id_faixa" value="<?= Html::encode($id_faixa) ?>">
                            <input type="hidden" name="id_playlist" value="<?= Html::encode($playlist->id) ?>">
                            <br>


                            <div class="form-group">
                                <?= Html::submitButton('Delete', ['class' => 'btn btn-danger']) ?>
                            </div>

                            <?php ActiveForm::end(); ?>
                            <?= Html::a('Edit', ['playlist/update', 'id' => $playlist->id], ['class' => 'btn btn-primary']) ?>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
    </div>
</div>




<!-- ##### Song Area End ##### -->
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