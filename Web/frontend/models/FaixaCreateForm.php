<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use frontend\models\Faixa;
use yii\web\UploadedFile;

/**
 * This is the model class for table "faixa".
 *
 * @property int $id
 * @property int $id_artista
 * @property string $ficheiro
 * @property string $titulo
 * @property string $nome_artista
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
class FaixaCreateForm extends Model
{

    public $ficheiro;
    public $titulo;
    public $duracao;
    public $formato;
    public $preco;
    public $uploadFile;



    public function rules()
    {
        return [

            [[ 'titulo', 'duracao', 'preco'], 'required'],
            [['ficheiro'], 'string', 'max' => 255],
            [['duracao'], 'safe'],
            [['preco'], 'number'],
            [['titulo'], 'string', 'max' => 255],
            [['formato'], 'string', 'max' => 5],
            [['uploadFile'], 'file', 'extensions' => 'mp3, wav, flac', 'maxSize' => 1024 * 1024 * 100],
        ];
    }



    public function createFaixa()
    {
        if ($this->validate()) {
            // all inputs are valid
        } else {
            $errors = $this->errors;
        }

        $this->ficheiro = UploadedFile::getInstance($this, 'uploadFile');
        $fileName = uniqid() . '.' . $this->ficheiro->extension;
        $filePath = 'uploads/faixas/' . $fileName;

        $success = $this->ficheiro->saveAs($filePath);

        $faixa = new Faixa();
        $faixa->id_artista=Yii::$app->user->id;
        $faixa->ficheiro = $filePath;
        $faixa->titulo = $this->titulo;
        $faixa->duracao = $this->duracao;
        $faixa->formato = $this->formato;
        $faixa->preco = $this->preco;

        $result =  $faixa->save();



      return $result;

    }
}
