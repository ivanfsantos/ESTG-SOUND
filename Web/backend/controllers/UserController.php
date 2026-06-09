<?php

namespace backend\controllers;

use common\models\SignupForm;
use common\models\User;
use yii\data\ActiveDataProvider;
use yii\web\Controller;

class UserController extends Controller
{
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => User::find(), // Fetch all users
            'pagination' => [
                'pageSize' => 10, // Optional: set the number of records per page
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,]);
    }

    public function actionDelete($id)
    {
        \Yii::$app->db->createCommand()
            ->delete('auth_assignment', ['user_id' => $id])
            ->execute();
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }
    public function actionCreate()
    {
        $model = new SignupForm();

        if ($this->request->isPost) {

            if ($model->load($this->request->post())) {



                if ( $model->signupBackend()) {
                return $this->redirect(['index']);
            }
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    protected function findModel($id)
    {
        if (($model = User::findOne($id)) !== null) { // Substitua "User" pelo nome da sua classe de modelo, caso seja diferente.
            return $model;
        }

        throw new NotFoundHttpException('O registro solicitado não foi encontrado.');
    }


}
