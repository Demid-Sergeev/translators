<?php use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm; ?>

<?= Html::a('Create New Translator', ['translators/create'], ['class' => 'btn btn-primary pull-right']); ?>
<div class="clearfix"></div>
<?php if(Yii::$app->session->hasFlash('error')): ?>
    <div class="alert alert-error text-danger">
        <?= Yii::$app->session->getFlash('error'); ?>
    </div>
<?php endif; ?>

<?php if(Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success text-info">
        <?= Yii::$app->session->getFlash('success'); ?>
    </div>
<?php endif; ?>
<hr />
<?php $formSearch = ActiveForm::begin([
        'id' => 'search-form',
        'method' => 'get',
        'action' => Url::toRoute('translators/index')
]); ?>
<?= $formSearch->field($model, 'is_part_time')->dropdownList([
                0 => 'No',
                1 => 'Yes'
            ], ['class' => 'w-25 mb-3']); ?>
<div class="form-group">
    <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
</div>
<?php ActiveForm::end(); ?>
<hr />
<table class="table table-striped table-hover">
    <tr>
        <td>#</td>
        <td>First name</td>
        <td>Last name</td>
        <td>Available on holidays</td>
        <td>Actions</td>
    </tr>
    <?php foreach ($translators as $translator): ?>
        <tr>
            <td>
                <?= Html::a($translator->id, ['translators/view', 'id' => $translator->id]); ?>
            </td>
            <td><?= Html::a($translator->first_name, ['translators/view', 'id' => $translator->id]); ?></td>
            <td><?= $translator->last_name; ?></td>
            <td><?= $translator->is_part_time ? 'Yes' : 'No'; ?></td>
            <td>
                <?= Html::a('EDIT', ['translators/edit', 'id' => $translator->id], ['class' => 'btn btn-primary']); ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<hr />
<div class="text-center font-weight-bold" id="result"></div>
<?= Html::button('Test list', ['class' => 'btn btn-secondary btn-test mx-5', 'data-url' => Url::toRoute('api/phrase/list')]) ?>
<?= Html::button('Test fail', ['class' => 'btn btn-warning btn-test mx-5', 'data-url' => Url::toRoute('api/phrase/fail')]) ?>
