<?php

use yii\db\Migration;

/**
 * Class m241120_193947_rename_table_utilizadores
 */
class m241120_193947_rename_table_utilizadores extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->renameTable('utilizadores', 'ouvintes');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {

    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241120_193947_rename_table_utilizadores cannot be reverted.\n";

        return false;
    }
    */
}
