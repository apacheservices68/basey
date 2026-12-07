<?php

use yii\db\Migration;

/**
 * Resource tool: alt text, content hash (duplicate detection), size and image dimensions.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class m261207_100000_resource_meta extends Migration
{
    public function safeUp()
    {
        $t = '{{%resource}}';
        $this->addColumn($t, 'alt', $this->string(255)->notNull()->defaultValue('')->after('body'));
        $this->addColumn($t, 'hash', $this->string(40)->null()->after('type'));
        $this->addColumn($t, 'size', $this->bigInteger()->notNull()->defaultValue(0)->after('hash'));
        $this->addColumn($t, 'width', $this->integer()->notNull()->defaultValue(0)->after('size'));
        $this->addColumn($t, 'height', $this->integer()->notNull()->defaultValue(0)->after('width'));
        $this->createIndex('idx_hash_rs', $t, 'hash');
    }

    public function safeDown()
    {
        $t = '{{%resource}}';
        $this->dropIndex('idx_hash_rs', $t);
        foreach (['height', 'width', 'size', 'hash', 'alt'] as $column) {
            $this->dropColumn($t, $column);
        }
        return true;
    }
}
