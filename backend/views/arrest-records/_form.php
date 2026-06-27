<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Cases;
use common\models\Criminals;
use common\models\Officers;


/** @var yii\web\View $this */
/** @var common\models\ArrestRecords $model */
/** @var yii\widgets\ActiveForm $form */

$cases = ArrayHelper::map(Cases::find()->all(),'id','title');
$criminals = ArrayHelper::map(Criminals::find()->all(),'id','first_name');
$officers = ArrayHelper::map(Officers::find()->all(),'id','first_name');

?>

<div class="arrest-records-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'criminal_id')->dropDownList($criminals,['prompt'=>'Select Criminal']) ?>

    <?= $form->field($model, 'officer_id')->dropDownList($officers,['prompt'=>'Select Officer']) ?>

    <?= $form->field($model, 'case_id')->dropDownList($cases,['prompt'=>'Select Case']) ?>

    <?= $form->field($model, 'charges')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'arrest_date')->textInput() ?>

    <?= $form->field($model, 'location')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'notes')->textarea(['rows' => 6]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
