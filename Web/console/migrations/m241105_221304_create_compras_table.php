<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%compras}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%utilizadores}}`
 */
class m241105_221304_create_compras_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%compras}}', [
            'id' => $this->primaryKey(),
            'id_utilizador' => $this->integer()->notNull(),
            'estado' => $this->boolean()->notNull(),
            'data' => $this->date()->notNull(),
        ]);

        // creates index for column `id_utilizador`
        $this->createIndex(
            '{{%idx-compras-id_utilizador}}',
            '{{%compras}}',
            'id_utilizador'
        );

        // add foreign key for table `{{%utilizadores}}`
        $this->addForeignKey(
            '{{%fk-compras-id_utilizador}}',
            '{{%compras}}',
            'id_utilizador',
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
            '{{%fk-compras-id_utilizador}}',
            '{{%compras}}'
        );

        // drops index for column `id_utilizador`
        $this->dropIndex(
            '{{%idx-compras-id_utilizador}}',
            '{{%compras}}'
        );

        $this->dropTable('{{%compras}}');
    }
}
