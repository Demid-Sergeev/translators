<?php

namespace backend\module\api\controllers;

use yii\web\Controller;

class PhraseController extends Controller
{
    public function actionList()
    {
        return 'Список переводчиков готов';
    }

    public function actionFail()
    {
        return 'Нет свободных переводчиков';
    }
}