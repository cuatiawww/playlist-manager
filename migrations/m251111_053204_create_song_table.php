<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%song}}`.
 */
class m251111_053204_create_song_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%song}}', [
            'id' => $this->primaryKey(),
            'playlist_id' => $this->integer()->notNull(),
            'title' => $this->string(255)->notNull(),
            'url' => $this->string(500)->notNull(),
            'source' => $this->string(50)->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk-song-playlist_id',
            '{{%song}}',
            'playlist_id',
            '{{%playlist}}',
            'id',
            'CASCADE'
        );

        $this->createIndex('idx-song-playlist_id', '{{%song}}', 'playlist_id');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-song-playlist_id', '{{%song}}');
        $this->dropIndex('idx-song-playlist_id', '{{%song}}');
        $this->dropTable('{{%song}}');
    }
}
