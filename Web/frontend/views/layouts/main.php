<?php
/** @var \yii\web\View $this */
/** @var string $content */

use common\widgets\Alert;
use frontend\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <base href="<?= Yii::getAlias('@web') ?>/">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header>
    <?php
    // Get the current route
    $currentRoute = Yii::$app->controller->id . '/' . Yii::$app->controller->action->id;

    // Only show the navbar if NOT on 'playlist/playlist_item'
    if ($currentRoute !== 'playlist/playlist_item'): ?>
        <?php
        NavBar::begin([
            'brandLabel' => 'ESTG SOUND',
            'brandUrl' => Yii::$app->homeUrl,
            'options' => [
                'class' => 'navbar navbar-expand-md navbar-dark bg-dark fixed-top classy-nav-container breakpoint-off light left navbarMain',
            ],
        ]);

        $menuItems = [
            ['label' => 'Home', 'url' => ['/site/index']],
            ['label' => 'Biblioteca', 'url' => ['/playlist/biblioteca']],
        ];

        if (Yii::$app->user->can('criarFaixa')) {
            $menuItems[] = ['label' => 'Upload', 'url' => ['/faixa/create']];
        }

        if (Yii::$app->user->isGuest) {
            $menuItems[] = ['label' => 'Signup', 'url' => ['/site/signup']];
        }

        echo "<div class='container'>";
        echo "<div class='classy-navbar justify-content-between'>";
        echo Nav::widget([
            'options' => ['class' => 'navbar-nav classynav'],
            'items' => $menuItems,
        ]);
        echo "<div class='login-register-cart-button d-flex align-items-center'>";

        if (Yii::$app->user->isGuest) {
            echo Html::tag('div', Html::a('Login', ['/site/login'], ['class' => ['btn btn-link login']]), ['class' => ['login-register-btn mr-50']]);
        } else {
            ?>
            <div class="classynav">
                <ul>
                    <li class="cn-dropdown-item has-down"><a href="#">Conta</a>
                        <ul class="dropdown">
                            <li><a class="subItems" href="<?= Yii::$app->urlManager->createUrl(['profile/index', 'id' => Yii::$app->user->id]) ?>">Perfil</a></li>
                            <li><a class="subItems" href="./site/">Notificações</a></li>
                            <li><a class="subItems" href="./site/contact">Denunciar</a></li>
                            <li><?php
                                echo Html::beginForm(['/site/logout'], 'post', ['class' => 'login-register-btn mr-50 logout'])
                                    . Html::submitButton(
                                        'Logout (' . Yii::$app->user->identity->username . ')',
                                        ['class' => 'btn btn-link logout subItems']
                                    )
                                    . Html::endForm();
                                ?>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
            <?php
        }
        echo "</div>";
        echo "</div>";
        echo "</div>";
        NavBar::end();
        ?>
    <?php endif; // End of navbar condition ?>
</header>

<main role="main" class="flex-shrink-0">
    <div>
        <?= Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]) ?>
        <?= Alert::widget() ?>
        <?= "<br/><br/>" . $content ?>
    </div>
</main>

<footer class="footer mt-auto py-3 text-muted">
    <div class="container">
        <p class="float-start">&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></p>
    </div>
</footer>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage(); ?>
