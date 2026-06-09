<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%historico}}`.
 */
class m241205_193824_create_historico_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%historico}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'id_faixa' => $this->integer()->notNull(),
        ]);

        // Add foreign key for `user_id`
        $this->addForeignKey(
            'fk-historico-user_id',
            '{{%historico}}',
            'user_id',
            '{{%user}}',  // Assuming the table for users is named 'user'
            'id',
            'CASCADE'
        );

        // Add foreign key for `id_faixa`
        $this->addForeignKey(
            'fk-historico-id_faixa',
            '{{%historico}}',
            'id_faixa',
            '{{%faixas}}',  // Assuming the table for tracks is named 'faixas'
            'id',
            'CASCADE'
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-historico-user_id', '{{%historico}}');
        $this->dropForeignKey('fk-historico-id_faixa', '{{%historico}}');

        // Drop the table
        $this->dropTable('{{%historico}}');
    }
}
