<?php

namespace frontend\controllers;

use frontend\models\Faixa;
use frontend\models\FaixaCreateForm;
use frontend\models\FaixaSearch;
use Yii;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * FaixaController implements the CRUD actions for Faixa model.
 */
class FaixaController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Faixa models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new FaixaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('indexLoggado', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Faixa model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Faixa model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        if (!Yii::$app->user->can('criarFaixa')) {
            throw new ForbiddenHttpException('You are not allowed to upload tracks.');
        }

        $model = new FaixaCreateForm();

        if ($this->request->isPost) {

            if ($model->load($this->request->post())){


                if( $model->createFaixa()) {
                return $this->goHome();
            }
            }

        }
        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Faixa model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $faixa = Faixa::findOne($id);

        $model = new FaixaCreateForm();

        $model->setAttributes($faixa->attributes);

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $faixa->titulo = $model->titulo;
            $faixa->duracao = $model->duracao;
            $faixa->formato = $model->formato;
            $faixa->preco = $model->preco;


            if ($faixa->save()) {
                Yii::$app->session->setFlash('success', 'Track updated successfully.');
                return $this->redirect(['profile/index','id'=> $faixa->id_artista]);  // Redirect to the profile page after updating
            } else {
                Yii::$app->session->setFlash('error', 'Failed to update the track.');
            }
        }

        return $this->render('update', [
            'model' => $model,
            'faixa' => $faixa,
        ]);
    }

    /**
     * Deletes an existing Faixa model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {

        $faixa = Faixa::findOne($id);
        $this->findModel($id)->delete();


        return $this->redirect(['profile/index','id'=> $faixa->id_artista]);
    }

    /**
     * Finds the Faixa model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Faixa the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Faixa::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
