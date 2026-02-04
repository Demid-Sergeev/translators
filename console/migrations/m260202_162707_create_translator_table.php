<?php

use backend\models\Translator;
use yii\db\Migration;

/**
 * Handles the creation of table `{{%translators}}`.
 */
class m260202_162707_create_translator_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%translator}}', [
            'id' => $this->primaryKey(),
            'first_name' => $this->string(100),
            'last_name' => $this->string(100),
            'is_part_time' => $this->boolean()
        ]);

        $faker = Faker\Factory::create();

        // seed 10 fake translators
        for ($i = 1; $i <= 10; $i++) {
            $translator = new Translator();
            $translator->first_name = $faker->firstName;
            $translator->last_name = $faker->lastName;
            $translator->is_part_time = $faker->boolean;
            $translator->save();
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%translators}}');
    }
}
