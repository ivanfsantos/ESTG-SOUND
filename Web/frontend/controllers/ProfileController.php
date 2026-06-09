<?php

namespace frontend\controllers;

use frontend\models\Artista;
use frontend\models\FaixaSearch;
use Yii;

class ProfileController extends \yii\web\Controller
{
    public function actionIndex($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }


        $artista = Artista::findOne($id);
        $searchModel = new FaixaSearch();

        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->query->andWhere(['id_artista' => $id]);

        return $this->render('index', [
            'user' => $artista,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,

        ]);
    }

}
