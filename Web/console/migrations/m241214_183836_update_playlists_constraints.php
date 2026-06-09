<?php

use yii\db\Migration;

/**
 * Class m241214_183836_update_playlists_constraints
 */
class m241214_183836_update_playlists_constraints extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropIndex('id_utilizador', 'playlists');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->createIndex('id_utilizador', 'playlists', 'id_utilizador', true);

    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241214_183836_update_playlists_constraints cannot be reverted.\n";

        return false;
    }
    */
}
