<?php

use yii\db\Migration;

/**
 * Class m241129_174918_create_update_campos
 */
class m241129_174918_create_update_campos extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $tables = ['playlists', 'compras', 'faturas', 'notificacoes'];

        foreach ($tables as $table) {
            // Drop the old foreign key
            $this->dropForeignKey("fk-{$table}-id_utilizador", $table);

            // Rename the column
            $this->renameColumn($table, 'id_utilizador', 'user_id');

            // Add the new foreign key
            $this->addForeignKey(
                "fk-{$table}-user_id", // New foreign key name
                $table,               // Current table
                'user_id',            // Column in the current table
                'user',               // New referenced table
                'id',                 // Referenced column
                'CASCADE',            // ON DELETE option
                'CASCADE'             // ON UPDATE option
            );
        }
    }

    public function safeDown()
    {
        // List of tables to reverse the update
        $tables = ['playlists', 'compras', 'faturas', 'notificacoes'];

        foreach ($tables as $table) {
            // Drop the new foreign key
            $this->dropForeignKey("fk-{$table}-user_id", $table);

            // Rename the column back to its original name
            $this->renameColumn($table, 'user_id', 'id_utilizador');

            // Add the original foreign key back
            $this->addForeignKey(
                "fk-{$table}-id_utilizador", // Old foreign key name
                $table,                      // Current table
                'id_utilizador',             // Column in the current table
                'ouvintes',                  // Original referenced table
                'id',                        // Original referenced column
                'CASCADE',                   // ON DELETE option
                'CASCADE'                    // ON UPDATE option
            );
        }
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241129_174918_create_update_campos cannot be reverted.\n";

        return false;
    }
    */
}
