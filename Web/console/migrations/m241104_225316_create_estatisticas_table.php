<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%estatistica}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%artista}}`
 */
class m241104_225316_create_estatisticas_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%estatisticas}}', [
            'id' => $this->integer()->notNull()->unique(),
            'vendas' => $this->integer()->notNull(),
            'valor_creditos' => $this->float()->notNull(),
        ]);



        // add foreign key for table `{{%artista}}`
        $this->addForeignKey(
            '{{%fk-estatisticas-id}}',
            '{{%estatisticas}}',
            'id',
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
            '{{%fk-estatisticas-id}}',
            '{{%estatisticas}}'
        );




        $this->dropTable('{{%estatisticas}}');
    }
}
