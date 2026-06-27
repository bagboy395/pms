<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
?>

<div class="complaints-form">
<?php $form = ActiveForm::Begin();?>
<?= $form->field($model,'full_name')->textInput(['maxlength'=>true]);?>
<?= $form->field($model,'contact')->textInput(['maxlength'=> true]);?>
<?= $form->field($model,'type')->textInput(['maxlength'=>true]);?>
<?= $form->field($model,'location')->textInput(['maxlength'=> true]);?>
<?= $form->field($model,'description')->textarea(['rows'=>6]);?>
<?= $form->field($model,'status')->dropDownList([
    'pending'=>'Pending',
    'reviewed'=>'Reviewed',
    'resolved'=>'Resolved',
])?>
<?= $form->field($model,'incident_date')->textInput(['maxlength'=>true]);?>
<div class="form-group">
    <?= Html::submitButton('save',['class'=> 'btn btn-success']);?>
</div>

<?php ActiveForm::end();?>

</div>