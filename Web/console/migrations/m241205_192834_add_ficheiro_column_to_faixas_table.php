<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%faixas}}`.
 */
class m241205_192834_add_ficheiro_column_to_faixas_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%faixas}}', 'ficheiro', $this->string()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%faixas}}', 'ficheiro');
    }
}
