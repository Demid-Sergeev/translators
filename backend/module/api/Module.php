<?php

namespace backend\module\api;

class Module extends \yii\base\Module
{
    public $defaultController = 'phrase';
    public $controllerNamespace = 'backend\module\api\controllers';

    public function init()
    {
        parent::init();

        // custom initialization code goes here
    }
}