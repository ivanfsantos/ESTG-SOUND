<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%compras_faixas}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%faixa}}`
 * - `{{%compras}}`
 */
class m241105_221731_create_compras_faixas_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%compras_faixas}}', [
            'id_faixa' => $this->integer()->notNull(),
            'id_compra' => $this->integer()->notNull(),
        ]);

        // creates index for column `id_faixa`
        $this->createIndex(
            '{{%idx-compras_faixas-id_faixa}}',
            '{{%compras_faixas}}',
            'id_faixa'
        );

        // add foreign key for table `{{%faixa}}`
        $this->addForeignKey(
            '{{%fk-compras_faixas-id_faixa}}',
            '{{%compras_faixas}}',
            'id_faixa',
            '{{%faixa}}',
            'id',
            'CASCADE'
        );

        // creates index for column `id_compra`
        $this->createIndex(
            '{{%idx-compras_faixas-id_compra}}',
            '{{%compras_faixas}}',
            'id_compra'
        );

        // add foreign key for table `{{%compras}}`
        $this->addForeignKey(
            '{{%fk-compras_faixas-id_compra}}',
            '{{%compras_faixas}}',
            'id_compra',
            '{{%compras}}',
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
            '{{%fk-compras_faixas-id_faixa}}',
            '{{%compras_faixas}}'
        );

        // drops index for column `id_faixa`
        $this->dropIndex(
            '{{%idx-compras_faixas-id_faixa}}',
            '{{%compras_faixas}}'
        );

        // drops foreign key for table `{{%compras}}`
        $this->dropForeignKey(
            '{{%fk-compras_faixas-id_compra}}',
            '{{%compras_faixas}}'
        );

        // drops index for column `id_compra`
        $this->dropIndex(
            '{{%idx-compras_faixas-id_compra}}',
            '{{%compras_faixas}}'
        );

        $this->dropTable('{{%compras_faixas}}');
    }
}
