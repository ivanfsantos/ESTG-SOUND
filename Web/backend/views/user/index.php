<?php

use common\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\User $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Utilizadores';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="utilizadores-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <p>
        <?= Html::a('Create Utilizador', ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        // 'filterModel' => $searchModel,
        'columns' => [
            'id',
            'username',
            [
                'label' => 'Role', // Rótulo da coluna
                'value' => function ($model) {
                    // Obter os papéis associados ao usuário
                    $roles = Yii::$app->authManager->getRolesByUser($model->id);
                    // Extrair os nomes dos papéis e concatenar
                    return implode(', ', array_keys($roles));
                },
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    'delete' => function ($url, $model, $key) {
                        return Html::a(
                            'Eliminar',
                            ['delete', 'id' => $model->id],
                            [
                                'class' => 'btn btn-danger',
                                'data-method' => 'post', // Envia a requisição como POST
                                'data-confirm' => 'Tem certeza que deseja excluir este item?',
                            ]
                        );
                    },
                ],
                ],
        ],
    ]); ?>


</div>
