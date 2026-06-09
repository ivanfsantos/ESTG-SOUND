<?php

use yii\db\Migration;

/**
 * Class m241129_182955_create_table_reclamacao
 */
class m241129_182955_create_table_reclamacao extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Criar a tabela 'reclamacao'
        $this->createTable('reclamacoes', [
            'id' => $this->primaryKey(), // Campo id como chave primária
            'user_id' => $this->integer()->notNull(), // Campo user_id (chave estrangeira para a tabela 'user')
            'id_faixa' => $this->integer()->notNull(), // Campo id_faixa (chave estrangeira para a tabela 'faixa')
            'titulo' => $this->string()->notNull(), // Campo titulo da reclamação
            'mensagem' => $this->text()->notNull(), // Campo mensagem da reclamação
            'data' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'), // Campo data com timestamp atual
        ]);

        // Definir as chaves estrangeiras
        $this->addForeignKey(
            'fk-reclamacoes-user_id', // Nome da chave estrangeira
            'reclamacoes',            // Tabela
            'user_id',               // Coluna na tabela 'reclamacao'
            'user',                  // Tabela referenciada
            'id',                    // Coluna referenciada na tabela 'user'
            'CASCADE',               // Ação ao deletar o usuário
            'CASCADE'                // Ação ao atualizar o usuário
        );

        $this->addForeignKey(
            'fk-reclamacoes-id_faixa', // Nome da chave estrangeira
            'reclamacoes',             // Tabela
            'id_faixa',               // Coluna na tabela 'reclamacao'
            'faixa',                 // Tabela referenciada
            'id',                     // Coluna referenciada na tabela 'faixa'
            'CASCADE',                // Ação ao deletar a faixa
            'CASCADE'                 // Ação ao atualizar a faixa
        );
    }

    public function safeDown()
    {
        // Remover as chaves estrangeiras
        $this->dropForeignKey('fk-reclamacoes-user_id', 'reclamacoes');
        $this->dropForeignKey('fk-reclamacoes-id_faixa', 'reclamacoes');

        // Remover a tabela 'reclamacao'
        $this->dropTable('reclamacoes');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241129_182955_create_table_reclamacoes cannot be reverted.\n";

        return false;
    }
    */
}
