<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%faixa}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%artista}}`
 */
class m241104_232332_create_faixas_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%faixa}}', [
            'id' => $this->primaryKey(),
            'id_artista' => $this->integer()->notNull()->unique(),
            'titulo' => $this->string(255)->notNull(),
            'nome_artista' => $this->string(255)->notNull(),
            'binario' => $this->binary()->notNull(),
            'duracao' => $this->time()->notNull(),
            'formato' => $this->string(5),
            'preco' => $this->float()->notNull(),
        ]);

        // creates index for column `id_artista`
        $this->createIndex(
            '{{%idx-faixa-id_artista}}',
            '{{%faixa}}',
            'id_artista'
        );

        // add foreign key for table `{{%artista}}`
        $this->addForeignKey(
            '{{%fk-faixa-id_artista}}',
            '{{%faixa}}',
            'id_artista',
            '{{%artistas}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // drops foreign key for table `{{%artista}}`
        $this->dropForeignKey(
            '{{%fk-faixa-id_artista}}',
            '{{%faixa}}'
        );

        // drops index for column `id_artista`
        $this->dropIndex(
            '{{%idx-faixa-id_artista}}',
            '{{%faixa}}'
        );

        $this->dropTable('{{%faixa}}');
    }
}
