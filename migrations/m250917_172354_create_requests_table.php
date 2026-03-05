<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%requests}}`.
 */
class m250917_172354_create_requests_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%requests}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'amount' => $this->integer()->notNull(),
            'term' => $this->integer()->notNull(),
            'status' => $this->string(16),
        ]);

        $this->createIndex('idx-requests-user_id', '{{%requests}}', 'user_id');
        $this->createIndex('idx-requests-status', '{{%requests}}', 'status');
    }

    /**
     * {@inheritdoc} 
     */
    public function safeDown()
    {
        $this->dropTable('{{%requests}}');
    }
}
