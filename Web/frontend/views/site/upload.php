<?php
/** @var yii\web\View $this */
$this->title = 'Perfil';
use yii\helpers\Html;
// register module asset in view and store it to a variable
//CSS registers
//-------------------------------------------------------------
?>
<div class="breadcumb-area bg-img bg-overlay" style="background-image: url(img/bg-img/breadcumb2.jpg);">
    <div class="bradcumbContent">
        <h2>Publique a sua faixa</h2>
    </div>
</div>

<section class="elements-area mt-30 section-padding-100-0">
    <div class="container">
        <div class="row">

            <!-- ========== Buttons ========== -->
            <div class="col-12">
                <div class="elements-title mb-70">
                </div>
                <!-- Buttons -->
                <div class="oneMusic-buttons-area mb-100">
                    <a href="#" class="btn oneMusic-btn btn-2 m-2">Upload <i class="fa fa-angle-double-right"></i></a>
                </div>
            </div>

        </div>
    </div>
</section>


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
