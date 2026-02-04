<?php

namespace backend\models;

use yii\db\ActiveRecord;

class Translator extends ActiveRecord
{
    /**
     * @return string the name of the table associated with this ActiveRecord class.
     */
    public static function tableName()
    {
        return '{{translator}}';
    }

    /**
     * @return array primary key of the table
     **/
    public static function primaryKey()
    {
        return ['id'];
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'first_name' => 'First name',
            'last_name' => 'Last name',
            'is_part_time' => 'Available on holidays'
        ];
    }

    public function rules()
    {
        return [
            [['first_name', 'last_name', 'is_part_time'], 'required'],
        ];
    }
}