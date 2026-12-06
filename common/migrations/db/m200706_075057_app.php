x   <?php

use yii\db\Migration;

/**
 * Class m200706_075057_app
 */
class m200706_075057_app extends Migration
{
    /**
     * {@inheritdoc}
     * @throws \yii\base\Exception
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%app}}', [
            'id' => $this->bigPrimaryKey(),
            'name' => $this->string(200)->notNull(),
            'slug' => $this->string(255)->notNull(),
            'status' => $this->smallInteger()->notNull(),
            'description' => $this->text()->notNull(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ],$tableOptions);

        $this->insert('{{%app}}', [
            'id' => 1,
            'name' => 'starter kit layout',
            'description' => 'Yii 2 starter kit layout',
            'slug' => 'default',
            'status' => 1,
            'created_at' => time(),
            'updated_at' => time()
        ]);
        $this->insert('{{%app}}', [
            'id' => 2,
            'name' => 'Bách Hóa Đậu',
            'description' => 'Bách Hóa Đậu',
            'slug' => 'bhd',
            'status' => 1,
            'created_at' => time(),
            'updated_at' => time()
        ]);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
//        echo "m200706_075057_app cannot be reverted.\n";
        $this->dropTable('{{%app}}');

        return true;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200706_075057_app cannot be reverted.\n";

        return false;
    }
    */
}
