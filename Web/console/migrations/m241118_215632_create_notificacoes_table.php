<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%notificacoes}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%utilizadores}}`
 * - `{{%faixa}}`
 */
class m241118_215632_create_notificacoes_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%notificacoes}}', [
            'id' => $this->primaryKey(),
            'id_utilizador' => $this->integer()->notNull(),
            'id_faixa' => $this->integer()->notNull(),
            'mensagem' => $this->text()->notNull(),
            'data' => $this->timestamp()->notNull(),
        ]);

        // creates index for column `id_utilizador`
        $this->createIndex(
            '{{%idx-notificacoes-id_utilizador}}',
            '{{%notificacoes}}',
            'id_utilizador'
        );

        // add foreign key for table `{{%utilizadores}}`
        $this->addForeignKey(
            '{{%fk-notificacoes-id_utilizador}}',
            '{{%notificacoes}}',
            'id_utilizador',
            '{{%utilizadores}}',
            'id',
            'CASCADE'
        );

        // creates index for column `id_faixa`
        $this->createIndex(
            '{{%idx-notificacoes-id_faixa}}',
            '{{%notificacoes}}',
            'id_faixa'
        );

        // add foreign key for table `{{%faixa}}`
        $this->addForeignKey(
            '{{%fk-notificacoes-id_faixa}}',
            '{{%notificacoes}}',
            'id_faixa',
            '{{%faixa}}',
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
            '{{%fk-notificacoes-id_utilizador}}',
            '{{%notificacoes}}'
        );

        // drops index for column `id_utilizador`
        $this->dropIndex(
            '{{%idx-notificacoes-id_utilizador}}',
            '{{%notificacoes}}'
        );

        // drops foreign key for table `{{%faixa}}`
        $this->dropForeignKey(
            '{{%fk-notificacoes-id_faixa}}',
            '{{%notificacoes}}'
        );

        // drops index for column `id_faixa`
        $this->dropIndex(
            '{{%idx-notificacoes-id_faixa}}',
            '{{%notificacoes}}'
        );

        $this->dropTable('{{%notificacoes}}');
    }
}
