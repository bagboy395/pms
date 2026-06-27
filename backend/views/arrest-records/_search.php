<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\ArrestRecordsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="arrest-records-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'criminal_id') ?>

    <?= $form->field($model, 'officer_id') ?>

    <?= $form->field($model, 'case_id') ?>

    <?= $form->field($model, 'charges') ?>

    <?php // echo $form->field($model, 'arrest_date') ?>

    <?php // echo $form->field($model, 'location') ?>

    <?php // echo $form->field($model, 'notes') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
