<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%linhas_faturas}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%faturas}}`
 */
class m241105_223951_create_linhas_faturas_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%linhas_faturas}}', [
            'id' => $this->primaryKey(),
            'id_fatura' => $this->integer()->notNull(),
            'descricao' => $this->text()->notNull(),
            'valor' => $this->float()->notNull()
        ]);

        // creates index for column `id_fatura`
        $this->createIndex(
            '{{%idx-linhas_faturas-id_fatura}}',
            '{{%linhas_faturas}}',
            'id_fatura'
        );

        // add foreign key for table `{{%faturas}}`
        $this->addForeignKey(
            '{{%fk-linhas_faturas-id_fatura}}',
            '{{%linhas_faturas}}',
            'id_fatura',
            '{{%faturas}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // drops foreign key for table `{{%faturas}}`
        $this->dropForeignKey(
            '{{%fk-linhas_faturas-id_fatura}}',
            '{{%linhas_faturas}}'
        );

        // drops index for column `id_fatura`
        $this->dropIndex(
            '{{%idx-linhas_faturas-id_fatura}}',
            '{{%linhas_faturas}}'
        );

        $this->dropTable('{{%linhas_faturas}}');
    }
}
