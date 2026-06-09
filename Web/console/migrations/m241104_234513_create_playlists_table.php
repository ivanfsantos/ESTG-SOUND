<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%playlists}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%utilizadores}}`
 */
class m241104_234513_create_playlists_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%playlists}}', [
            'id' => $this->primaryKey(),
            'id_utilizador' => $this->integer()->notNull()->unique(),
            'titulo' => $this->string(255)->notNull(),
        ]);

        // creates index for column `id_utilizador`
        $this->createIndex(
            '{{%idx-playlists-id_utilizador}}',
            '{{%playlists}}',
            'id_utilizador'
        );

        // add foreign key for table `{{%utilizadores}}`
        $this->addForeignKey(
            '{{%fk-playlists-id_utilizador}}',
            '{{%playlists}}',
            'id_utilizador',
            '{{%utilizadores}}',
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
            '{{%fk-playlists-id_utilizador}}',
            '{{%playlists}}'
        );

        // drops index for column `id_utilizador`
        $this->dropIndex(
            '{{%idx-playlists-id_utilizador}}',
            '{{%playlists}}'
        );

        $this->dropTable('{{%playlists}}');
    }
}
