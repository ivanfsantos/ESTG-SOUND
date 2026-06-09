<?php
/** @var yii\web\View $this */
$this->title = 'My Yii Application';
use yii\helpers\Html;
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
                            <?php echo Html::a('Login' . Html::tag('i',Html::encode(""), ['class' => 'fa fa-angle-double-right']),['/site/login'],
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
