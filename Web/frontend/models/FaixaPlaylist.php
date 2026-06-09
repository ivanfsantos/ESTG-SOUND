<?php

namespace frontend\models;

use Yii;

/**
 * This is the model class for table "faixas_playlists".
 *
 * @property int $id_faixa
 * @property int $id_playlist
 *
 * @property Faixa $faixa
 * @property Playlist $playlist
 */
class FaixaPlaylist extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'faixas_playlists';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_faixa', 'id_playlist'], 'required'],
            [['id_faixa', 'id_playlist'], 'integer'],
            [['id_faixa'], 'exist', 'skipOnError' => true, 'targetClass' => Faixa::class, 'targetAttribute' => ['id_faixa' => 'id']],
            [['id_playlist'], 'exist', 'skipOnError' => true, 'targetClass' => Playlist::class, 'targetAttribute' => ['id_playlist' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_faixa' => 'Id Faixa',
            'id_playlist' => 'Id Playlist',
        ];
    }

    /**
     * Gets query for [[Faixa]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFaixa()
    {
        return $this->hasOne(Faixa::class, ['id' => 'id_faixa']);
    }

    /**
     * Gets query for [[Playlist]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPlaylist()
    {
        return $this->hasOne(Playlist::class, ['id' => 'id_playlist']);
    }

    public static function primaryKey()
    {
        return ['id_faixa', 'id_playlist'];
    }

}
