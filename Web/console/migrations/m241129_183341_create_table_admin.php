<?php

use yii\db\Migration;

/**
 * Class m241129_183341_create_table_admin
 */
class m241129_183341_create_table_admin extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Criar a tabela 'admin', com os campos 'id' (chave estrangeira para 'user') e 'nome'
        $this->createTable('admins', [
            'id' => $this->integer()->notNull(),   // Chave estrangeira para 'user'
            'nome' => $this->string()->notNull(),  // Campo 'nome' (string), obrigatório
        ]);

        // Definir a chave primária da tabela 'admin' com base no campo 'id'
        $this->addPrimaryKey('pk-admins', 'admins', 'id');

        // Adicionar a chave estrangeira para a tabela 'user'
        $this->addForeignKey(
            'fk-admins-user_id',   // Nome da chave estrangeira
            'admins',               // Tabela de origem
            'id',                  // Coluna na tabela de origem (admin)
            'user',                // Tabela referenciada
            'id',                  // Coluna referenciada (user)
            'CASCADE',             // Ação ao excluir o usuário (excluirá o admin correspondente)
            'CASCADE'              // Ação ao atualizar o usuário (atualizará o id na tabela admin)
        );
    }

    public function safeDown()
    {
        // Remover a chave estrangeira
        $this->dropForeignKey('fk-admins-user_id', 'admins');

        // Remover a tabela 'admin'
        $this->dropTable('admins');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241129_183341_create_table_admin cannot be reverted.\n";

        return false;
    }
    */
}
