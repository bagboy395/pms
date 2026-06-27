<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper; //yii2 tool that converts DB results into arrrays
use common\models\Roles; //so we can query roles table and get info directly

/** @var yii\web\View $this */
/** @var common\models\Users $model */
/** @var yii\widgets\ActiveForm $form */

  $roles = ArrayHelper::map(Roles::find()->all(),'role_id','role_name');
?>

<div class="users-form">


    <?php $form = ActiveForm::begin(); ?>

   

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'password')->passwordInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->dropDownList([
        "Active",
        "Inactive",
        "Suspended",
    ],['prompt' => 'Select Status'] ) ?>

    <?= $form->field($model, 'role_id')->dropDownList($roles,['prompt'=>'Select Role' ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
