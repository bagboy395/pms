<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Cases;
use common\models\Officers;


/** @var yii\web\View $this */
/** @var common\models\Incidents $model */
/** @var yii\widgets\ActiveForm $form */

$cases = ArrayHelper::map(Cases::find()->all(),'id','title');
$officer = ArrayHelper::map(Officers::find()->all(),'id','first_name');
?>

<div class="incidents-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'case_id')->dropDownList($cases,['prompt'=>'Select Case']) ?>

    <?= $form->field($model, 'officer_id')->dropDownList($officer,['prompt'=>'Select Officer']) ?>

    <?= $form->field($model, 'type')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'location')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'incident_date')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
