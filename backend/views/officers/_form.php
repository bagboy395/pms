<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Users;
use common\models\Stations;

/** @var yii\web\View $this */
/** @var common\models\Officers $model */
/** @var yii\widgets\ActiveForm $form */

$users = ArrayHelper::map(Users::find()->where(['role_id' => 2]) ->all(),'user_id','name');
$station = ArrayHelper::map(Stations::find()->all(),'id','name');
?>

<div class="officers-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_id')->dropDownList($users,['prompt'=>'Select User']) ?>

    <?= $form->field($model, 'station_id')->dropDownList($station,['prompt'=>'Select Station']) ?>

    <?= $form->field($model, 'badge_number')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'rank')->dropDownList([ 'constable' => 'Constable', 'sergeant' => 'Sergeant', 'inspector' => 'Inspector', 'superintendent' => 'Superintendent', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'first_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'last_name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->dropDownList([ 'active' => 'Active', 'inactive' => 'Inactive', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'hire_date')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
