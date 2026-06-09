<?php

use yii\db\Migration;

/**
 * Class m241129_180350_create_update_campos
 */
class m241129_180350_create_update_campos extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('ouvintes', 'nif');
        $this->addColumn('ouvintes', 'nickname', $this->string()->notNull()->defaultValue(''));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m241129_180350_create_update_campos cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241129_180350_create_update_campos cannot be reverted.\n";

        return false;
    }
    */
}
