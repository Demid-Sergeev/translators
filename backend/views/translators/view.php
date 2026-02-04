<?php use yii\helpers\Html; ?>

<h1><?= $translator->first_name . ' ' . $translator->last_name; ?></h1>
<hr />
<p>Available on holidays: <strong><?= $translator->is_part_time ? 'Yes' : 'No'; ?></strong></p><br />

<div class="pull-right btn-group mt-3">
    <?= Html::a('Edit', ['translators/edit', 'id' => $translator->id], ['class' => 'btn btn-primary']); ?>
</div>