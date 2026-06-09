<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%faixas_playlists}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%faixa}}`
 * - `{{%playlists}}`
 */
class m241105_213030_create_faixas_playlists_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%faixas_playlists}}', [
            'id_faixa' => $this->integer()->notNull(),
            'id_playlist' => $this->integer()->notNull(),
        ]);

        // creates index for column `id_faixa`
        $this->createIndex(
            '{{%idx-faixas_playlists-id_faixa}}',
            '{{%faixas_playlists}}',
            'id_faixa'
        );

        // add foreign key for table `{{%faixa}}`
        $this->addForeignKey(
            '{{%fk-faixas_playlists-id_faixa}}',
            '{{%faixas_playlists}}',
            'id_faixa',
            '{{%faixa}}',
            'id',
            'CASCADE'
        );

        // creates index for column `id_playlist`
        $this->createIndex(
            '{{%idx-faixas_playlists-id_playlist}}',
            '{{%faixas_playlists}}',
            'id_playlist'
        );

        // add foreign key for table `{{%playlists}}`
        $this->addForeignKey(
            '{{%fk-faixas_playlists-id_playlist}}',
            '{{%faixas_playlists}}',
            'id_playlist',
            '{{%playlists}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // drops foreign key for table `{{%faixa}}`
        $this->dropForeignKey(
            '{{%fk-faixas_playlists-id_faixa}}',
            '{{%faixas_playlists}}'
        );

        // drops index for column `id_faixa`
        $this->dropIndex(
            '{{%idx-faixas_playlists-id_faixa}}',
            '{{%faixas_playlists}}'
        );

        // drops foreign key for table `{{%playlists}}`
        $this->dropForeignKey(
            '{{%fk-faixas_playlists-id_playlist}}',
            '{{%faixas_playlists}}'
        );

        // drops index for column `id_playlist`
        $this->dropIndex(
            '{{%idx-faixas_playlists-id_playlist}}',
            '{{%faixas_playlists}}'
        );

        $this->dropTable('{{%faixas_playlists}}');
    }
}
