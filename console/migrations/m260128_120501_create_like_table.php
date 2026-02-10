<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%like}}`.
 */
class m260128_120501_create_like_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%like}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'post_id' => $this->integer()->notNull(),
            'type' => $this->tinyInteger()->notNull()->comment('1=like, 0=dislike'),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-like-user_id', 'like', 'user_id');
        $this->createIndex('idx-like-post_id', 'like', 'post_id');
        $this->addForeignKey(
            'fk-like-user_id',
            'like',
            'user_id',
            'user',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-like-post_id',
            'like',
            'post_id',
            'post',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%like}}');
    }
}
