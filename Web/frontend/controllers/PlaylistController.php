<?php

namespace frontend\controllers;

use common\models\User;
use frontend\models\Faixa;
use frontend\models\Playlist;
use frontend\models\FaixaPlaylist;
use frontend\models\FaixaCreateForm;
use frontend\models\FaixaSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class PlaylistController extends Controller
{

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



    public function actionBiblioteca($id_faixa = null)
    {
        $user = Yii::$app->user->id;
        $playlists = Playlist::find()->where(['user_id' => $user])->all();

        if ($id_faixa) {
            return $this->render('add_to_playlist', [
                'playlists' => $playlists,
                'id_faixa' => $id_faixa,
            ]);
        } else {
            return $this->render('biblioteca', [
                'playlists' => $playlists,
                'id_faixa' => $id_faixa,
            ]);
        }
    }


    public function actionPlaylist_item($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $user = Yii::$app->user->id;
        $playlist = Playlist::findOne(['id' => $id, 'user_id' => $user]);



        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => FaixaPlaylist::find()
                ->joinWith(['faixa']) // Join the Faixa table to get track details
                ->where(['id_playlist' => $id]),
            'pagination' => ['pageSize' => 10],
        ]);

        return $this->render('playlist_item', [
            'playlist' => $playlist,
            'dataProvider' => $dataProvider,
        ]);
    }




    public function actionCreate()
    {

        $model = new Playlist();
        $model->user_id = Yii::$app->user->id;


        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Playlist created successfully.');
            return $this->redirect(['site/index']);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }




        function actionAddToPlaylist()

        {
            if(Yii::$app->request->isPost) {

                $playlistId = Yii::$app->request->post('id_playlist');
                $user = Yii::$app->user->id;
                $selectedPlaylist = Playlist::findOne(['id' => $playlistId, 'user_id' => $user]);

                if (!$selectedPlaylist) {
                    Yii::$app->session->setFlash('error', 'Invalid playlist selected.');
                } else {

                    $playlistFaixa = new FaixaPlaylist();
                    $playlistFaixa->id_playlist = $playlistId;
                    $playlistFaixa->id_faixa = Yii::$app->request->post('id_faixa'); ;

                    $playlistFaixa->save();

                }
            }

            return $this->goHome();
        }


    public function actionDelete($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $userId = Yii::$app->user->id;

        $playlist = Playlist::findOne(['id' => $id, 'user_id' => $userId]);


        $playlist->delete();

        return $this->redirect(['playlist/biblioteca']);
    }

    public function actionUpdate($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $userId = Yii::$app->user->id;
        $playlist = Playlist::findOne(['id' => $id, 'user_id' => $userId]);

        if ($playlist->load(Yii::$app->request->post()) && $playlist->save()) {
            return $this->redirect(['playlist/biblioteca']);
        }

        return $this->render('create', [
            'model' => $playlist,
        ]);
    }





}
