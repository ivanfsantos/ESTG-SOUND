<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%artista}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%utilizadores}}`
 */
class m241104_215751_create_artistas_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%artistas}}', [
            'id' => $this->integer()->notNull()->unique(),
            'saldo' => $this->float()->notNull(),
        ]);

        // add foreign key for table `{{%utilizadores}}`
        $this->addForeignKey(
            '{{%fk-artistas-id}}',
            '{{%artistas}}',
            'id',
            '{{%utilizadores}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // drops foreign key for table `{{%utilizadores}}`
        $this->dropForeignKey(
            '{{%fk-artistas-id}}',
            '{{%artistas}}'
        );
        $this->dropTable('{{%artistas}}');
    }
}
