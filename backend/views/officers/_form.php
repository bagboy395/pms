<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Users;
use common\models\Stations;

/** @var yii\web\View $this */
/** @var common\models\Officers $model */
/** @var yii\widgets\ActiveForm $form */

$users = ArrayHelper::map(Users::find()->where(['role_id' => 2])->all(), 'user_id', 'name');
$station = ArrayHelper::map(Stations::find()->all(), 'id', 'name');
?>

<div class="officers-form">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'needs-validation'],
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'form-label fw-semibold text-secondary small'],
            'inputOptions' => ['class' => 'form-control form-control-lg fs-6'], // Custom larger inputs
            'errorOptions' => ['class' => 'invalid-feedback d-block'],
        ],
    ]); ?>

    <div class="card border-0 shadow-sm p-4">
        
        <!-- System Relations -->
        <h5 class="text-primary mb-3 border-bottom pb-2">System Information</h5>
        <div class="row mb-4">
            <div class="col-md-6">
                <?= $form->field($model, 'user_id')->dropDownList($users, [
                    'prompt' => 'Select User Account',
                    'class' => 'form-select form-select-lg fs-6'
                ]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'station_id')->dropDownList($station, [
                    'prompt' => 'Select Assigned Station',
                    'class' => 'form-select form-select-lg fs-6'
                ]) ?>
            </div>
        </div>

        <!-- Personal Information -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Personal Details</h5>
        <div class="row mb-4">
            <div class="col-md-6">
                <?= $form->field($model, 'first_name')->textInput(['maxlength' => true, 'placeholder' => 'Enter First Name']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'last_name')->textInput(['maxlength' => true, 'placeholder' => 'Enter Last Name']) ?>
            </div>
        </div>

        <!-- Officer Credentials -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Credentials & Status</h5>
        <div class="row mb-4">
            <div class="col-md-6">
                <?= $form->field($model, 'badge_number')->textInput(['maxlength' => true, 'placeholder' => 'e.g. BADGE-1042']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'rank')->dropDownList([ 
                    'constable' => 'Constable', 
                    'sergeant' => 'Sergeant', 
                    'inspector' => 'Inspector', 
                    'superintendent' => 'Superintendent', 
                ], [
                    'prompt' => 'Select Officer Rank',
                    'class' => 'form-select form-select-lg fs-6'
                ]) ?>
            </div>
        </div>

        <!-- Contact & Dates -->
        <div class="row mb-4">
            <div class="col-md-4">
                <?= $form->field($model, 'phone')->textInput(['maxlength' => true, 'placeholder' => 'e.g. +237...']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'hire_date')->textInput([
                    'type' => 'date', // Changes textInput to native HTML5 Datepicker!
                ]) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'status')->dropDownList([ 
                    'active' => 'Active', 
                    'inactive' => 'Inactive', 
                ], [
                    'prompt' => 'Select Status',
                    'class' => 'form-select form-select-lg fs-6'
                ]) ?>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="form-group mt-3 d-flex justify-content-end gap-2">
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-light btn-lg px-4 fs-6']) ?>
            <?= Html::submitButton('Save Officer Profile', ['class' => 'btn btn-primary btn-lg px-5 fs-6']) ?>
        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>