<?php use yii\helpers\Html;
use yii\widgets\ActiveForm; ?>

<?php $form = ActiveForm::begin([
    'id' => 'translator-form',
    'options' => ['class' => 'form-horizontal'],
]);

$form->errorSummary($model)
?>
    <?= $form->field($model, 'first_name')->textInput(['class' => 'mb-3']); ?>
    <?= $form->field($model, 'last_name')->textInput(['class' => 'mb-3']); ?>
    <?= $form->field($model, 'is_part_time')->dropdownList([
                0 => 'No',
                1 => 'Yes'
            ], ['class' => 'w-25 mb-3']);
    ?>
    <div class="form-actions">
        <?= Html::submitButton('Submit', ['class' => 'btn btn-primary']); ?>
    </div>
<?php ActiveForm::end(); ?>