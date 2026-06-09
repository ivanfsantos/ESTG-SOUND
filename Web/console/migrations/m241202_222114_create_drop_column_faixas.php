<?php

use yii\db\Migration;

/**
 * Class m241202_222114_create_drop_column_faixas
 */
class m241202_222114_create_drop_column_faixas extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('{{%faixa}}', 'nome_artista');

        // Drop 'binario' column
        $this->dropColumn('{{%faixa}}', 'binario');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->addColumn('{{%faixa}}', 'nome_artista', $this->string()->notNull());
        $this->addColumn('{{%faixa}}', 'binario', $this->binary()->notNull());
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241202_222114_create_drop_column_faixas cannot be reverted.\n";

        return false;
    }
    */
}
