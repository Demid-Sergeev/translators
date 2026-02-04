<?php

namespace backend\models;

use backend\models\Translator;

class TranslatorSearch extends Translator
{

    public function search($params)
    {
        $query = Translator::find();
        $this->load($params);

        $query->andFilterWhere([
            'is_part_time' => $this->is_part_time
        ]);

        return $query->all();
    }
}