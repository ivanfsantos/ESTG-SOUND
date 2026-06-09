<?php

namespace frontend\models;

use common\models\User;
use Yii;

/**
 * This is the model class for table "playlists".
 *
 * @property int $id
 * @property int $user_id
 * @property string $titulo
 *
 * @property FaixaPlaylist[] $faixasPlaylists
 * @property User $user
 */
class Playlist extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'playlists';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'titulo'], 'required'],
            [['user_id'], 'integer'],
            [['titulo'], 'string', 'max' => 255],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'titulo' => 'Titulo',
        ];
    }

    /**
     * Gets query for [[FaixasPlaylists]].
     *
     * @return \yii\db\ActiveQuery
     */


    public function getFaixas()
    {
        return $this->hasMany(Faixa::class, ['id' => 'id_faixa'])
            ->viaTable('faixas_playlists', ['id_playlist' => 'id']);
    }


    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
