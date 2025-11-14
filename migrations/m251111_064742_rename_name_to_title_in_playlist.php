<?php

use yii\db\Migration;

class m251111_064742_rename_name_to_title_in_playlist extends Migration
{
    public function safeUp()
    {
        $this->renameColumn('playlist', 'name', 'title');
    }

    public function safeDown()
    {
        $this->renameColumn('playlist', 'title', 'name');
    }
}
