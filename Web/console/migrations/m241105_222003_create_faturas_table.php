<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%faturas}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%utilizadores}}`
 * - `{{%compras}}`
 */
class m241105_222003_create_faturas_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%faturas}}', [
            'id' => $this->primaryKey(),
            'id_utilizador' => $this->integer()->notNull(),
            'id_compra' => $this->integer()->notNull(),
            'data' => $this->date()->notNull(),
            'total' => $this->float()->notNull()
        ]);

        // creates index for column `id_utilizador`
        $this->createIndex(
            '{{%idx-faturas-id_utilizador}}',
            '{{%faturas}}',
            'id_utilizador'
        );

        // add foreign key for table `{{%utilizadores}}`
        $this->addForeignKey(
            '{{%fk-faturas-id_utilizador}}',
            '{{%faturas}}',
            'id_utilizador',
            '{{%utilizadores}}',
            'id',
            'CASCADE'
        );

        // creates index for column `id_compra`
        $this->createIndex(
            '{{%idx-faturas-id_compra}}',
            '{{%faturas}}',
            'id_compra'
        );

        // add foreign key for table `{{%compras}}`
        $this->addForeignKey(
            '{{%fk-faturas-id_compra}}',
            '{{%faturas}}',
            'id_compra',
            '{{%compras}}',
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
            '{{%fk-faturas-id_utilizador}}',
            '{{%faturas}}'
        );

        // drops index for column `id_utilizador`
        $this->dropIndex(
            '{{%idx-faturas-id_utilizador}}',
            '{{%faturas}}'
        );

        // drops foreign key for table `{{%compras}}`
        $this->dropForeignKey(
            '{{%fk-faturas-id_compra}}',
            '{{%faturas}}'
        );

        // drops index for column `id_compra`
        $this->dropIndex(
            '{{%idx-faturas-id_compra}}',
            '{{%faturas}}'
        );

        $this->dropTable('{{%faturas}}');
    }
}
