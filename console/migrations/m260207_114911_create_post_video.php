<?php

use yii\db\Migration;

class m260207_114911_create_post_video extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('post_video', [
            'id' => $this->primaryKey(),
            'post_id' => $this->integer()->notNull(),
            'video' => $this->string()->notNull(),
        ]);

        $this->createIndex('idx-post_video-post_id', 'post_video', 'post_id');
        $this->addForeignKey('fk-post_video-post_id', 'post_video', 'post_id', 'post', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m260207_114911_create_post_video cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260207_114911_create_post_video cannot be reverted.\n";

        return false;
    }
    */
}
