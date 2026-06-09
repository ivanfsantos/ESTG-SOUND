<?php

namespace frontend\models;

use Yii;

/**
 * This is the model class for table "artistas".
 *
 * @property int $id
 * @property float $saldo
 *
 * @property Estatisticas $estatisticas
 * @property Faixa $faixa
 * @property Ouvintes $id0
 */
class Artista extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'artistas';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'saldo'], 'required'],
            [['id'], 'integer'],
            [['saldo'], 'number'],
            [['id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'saldo' => 'Saldo',
        ];
    }

    /**
     * Gets query for [[Estatisticas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEstatisticas()
    {
        return $this->hasOne(Estatisticas::class, ['id' => 'id']);
    }

    /**
     * Gets query for [[Faixa]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFaixas()
    {
        return $this->hasOne(Faixa::class, ['id_artista' => 'id']);
    }

    /**
     * Gets query for [[Id0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getId0()
    {
        return $this->hasOne(Ouvinte::class, ['id' => 'id']);
    }
}
