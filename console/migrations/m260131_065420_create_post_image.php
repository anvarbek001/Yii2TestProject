<?php

use yii\db\Migration;

class m260131_065420_create_post_image extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('post_image', [
            'id' => $this->primaryKey(),
            'post_id' => $this->integer()->notNull(),
            'image' => $this->string()->notNull(),
            'sort_order' => $this->integer()->notNull()->defaultValue(0),
        ]);

        $this->createIndex('idx-post_image-post_id', 'post_image', 'post_id');
        $this->addForeignKey(
            'fk-post_image-post_id',
            'post_image',
            'post_id',
            'post',
            'id',
            'CASCADE',
            'CASCADE',
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m260131_065420_create_post_image cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260131_065420_create_post_image cannot be reverted.\n";

        return false;
    }
    */
}
