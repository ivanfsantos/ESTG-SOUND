<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%utilizadores}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%user}}`
 */
class m241104_213446_create_utilizadores_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%utilizadores}}', [
            'id' => $this->integer()->notNull()->unique(),
            'nif' => $this->integer()->notNull(),
        ]);


        // add foreign key for table `{{%user}}`
        $this->addForeignKey(
            '{{%fk-utilizadores-id}}',
            '{{%utilizadores}}',
            'id',
            '{{%user}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // drops foreign key for table `{{%user}}`
        $this->dropForeignKey(
            '{{%fk-utilizadores-id}}',
            '{{%utilizadores}}'
        );

        $this->dropTable('{{%utilizadores}}');
    }
}
