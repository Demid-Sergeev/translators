<?php

namespace backend\controllers;

use backend\models\Translator;
use backend\models\TranslatorSearch;
use Yii;
use yii\web\Controller;

class TranslatorsController extends Controller
{
    public $layout = 'blank';
    public $modelClass = 'backend\models\Translator';

    public function actionIndex()
    {
        $model = new TranslatorSearch();
        $translators = $model->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'translators' => $translators,
            'model' => $model
        ]);
    }

    public function actionView($id = null)
    {
        if (!$id) {
            Yii::$app->session->setFlash('error', 'A translator with that id does not exist');

            return $this->redirect(['translators/index']);
        }

        $translator = Translator::find()->where(['id' => $id])->one();

        if (!$translator) {
            Yii::$app->session->setFlash('error', 'A post with that id does not exist');

            return $this->redirect(['translators/index']);
        }

        return $this->render('view', [
            'translator' => $translator
        ]);
    }

    public function actionCreate()
    {
        $model = new Translator();

        return $this->showForm($model);
    }

    public function actionEdit($id = null)
    {
        if (!$id) {
            Yii::$app->session->setFlash('error', 'A translator with that id does not exist');

            return $this->redirect(['translators/index']);
        }

        $model = Translator::find()->where(['id' => $id])->one();

        if (!$model) {
            Yii::$app->session->setFlash('error', 'A translator with that id does not exist');

            return $this->redirect(['translators/index']);
        }

        return $this->showForm($model);
    }

    public function showForm(Translator $model)
    {
        $errors = null;

        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());

            if ($model->validate()) {
                $model->save();

                return $this->redirect(['translators/view', 'id' => $model->id]);
            } else {
                $errors = $model->errors;
            }
        }

        return $this->render('create', [
            'model' => $model,
            'errors' => $errors
        ]);
    }
}