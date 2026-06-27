<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Officers;

/** @var yii\web\View $this */
/** @var common\models\Cases $model */
/** @var yii\widgets\ActiveForm $form */

$officers = ArrayHelper::map(Officers::find()->all(),'id','first_name')

?>

<div class="cases-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'officer_id')->dropDownList($officers,['prompt'=>'Select Officer']) ?>

    <?= $form->field($model, 'case_number')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'status')->dropDownList([ 'open' => 'Open', 'closed' => 'Closed', 'pending' => 'Pending', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'priority')->dropDownList([ 'low' => 'Low', 'medium' => 'Medium', 'high' => 'High', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'date_opened')->textInput() ?>

    <?= $form->field($model, 'date_closed')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
