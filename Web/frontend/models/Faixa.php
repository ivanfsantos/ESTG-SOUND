<?php

namespace frontend\models;

use Yii;

/**
 * This is the model class for table "faixa".
 *
 * @property int $id
 * @property int $id_artista
 * @property string $ficheiro
 * @property string $titulo
 * @property string $duracao
 * @property string|null $formato
 * @property float $preco
 *
 * @property Artista $artista
 * @property ComprasFaixas[] $comprasFaixas
 * @property FaixasPlaylists[] $faixasPlaylists
 * @property Notificacoes[] $notificacoes
 * @property Reclamacoes[] $reclamacoes
 */
class Faixa extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'faixas';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [

            [['id_artista', 'titulo', 'duracao', 'preco',], 'required'],
            [['id_artista'], 'integer'],
            [['ficheiro'], 'string', 'max' => 255],
            [['duracao'], 'safe'],
            [['preco'], 'number'],
            [['titulo'], 'string', 'max' => 255],
            [['formato'], 'string', 'max' => 5],
          //  [['id_artista'], 'exist', 'skipOnError' => true, 'targetClass' => Artista::class, 'targetAttribute' => ['id_artista' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_artista' => 'Id Artista',
            'ficheiro' => 'Path',
            'titulo' => 'Título',
            'duracao' => 'Duração',
            'formato' => 'Formato',
            'preco' => 'Preço',
        ];
    }

    /**
     * Gets query for [[Artista]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getArtista()
    {
        return $this->hasOne(Artista::class, ['id' => 'id_artista']);
    }

    public function getOuvinte()
    {
        return $this->hasOne(Ouvinte::class, ['id' => 'id_artista']);
    }

    /**
     * Gets query for [[ComprasFaixas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getComprasFaixas()
    {
        return $this->hasMany(CompraFaixa::class, ['id_faixa' => 'id']);
    }

    /**
     * Gets query for [[FaixasPlaylists]].
     *
     * @return \yii\db\ActiveQuery
     */


    public function getPlaylists()
    {
        return $this->hasMany(Playlist::class, ['id' => 'id_playlist'])
            ->viaTable('faixas_playlists', ['id_faixa' => 'id']);
    }


    /**
     * Gets query for [[Notificacoes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotificacoes()
    {
        return $this->hasMany(Notificacao::class, ['id_faixa' => 'id']);
    }

    /**
     * Gets query for [[Reclamacoes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReclamacoes()
    {
        return $this->hasMany(Reclamacao::class, ['id_faixa' => 'id']);
    }
}
