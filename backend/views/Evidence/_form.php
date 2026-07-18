<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Cases;
use common\models\Officers;

/** @var yii\web\View $this */
/** @var common\models\Evidence $model */
/** @var yii\widgets\ActiveForm $form */

// 1. Fetch case files and map them using a custom dynamic callback
$casesRecords = Cases::find()->all();
$casesList = ArrayHelper::map(
    $casesRecords,
    'id',
    function ($case) {
        // Combines Case Number and Title for zero-error indexing
        return $case->case_number . ': ' . $case->title;
    }
);

// 2. Fetch officers and construct options with full name and badge details
$officerRecords = Officers::find()->all();
$officersList = ArrayHelper::map(
    $officerRecords,
    'id',
    function ($officer) {
        // Concatenates full name and badge inside a readable parenthesis structure
        return $officer->first_name . ' ' . $officer->last_name . ' (' . $officer->badge_number . ')';
    }
);
?>

<div class="evidence-form">

    <!-- 
      Configure ActiveForm globally:
      - 'needs-validation' utilizes client-side form validation.
      - We apply uniform large inputs ('form-control-lg') and custom label classes.
    -->
    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'needs-validation'],
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'form-label fw-semibold text-secondary small'],
            'inputOptions' => ['class' => 'form-control form-control-lg fs-6'],
            'errorOptions' => ['class' => 'invalid-feedback d-block'],
        ],
    ]); ?>

    <!-- Wrapper inside our signature shadow card panel -->
    <div class="card border-0 shadow-sm p-4">
        
        <!-- Section 1: Case Connection -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Case Connection</h5>
        <div class="row mb-4">
            <!-- Occupies full width on smaller screens, fits nicely on larger layouts -->
            <div class="col-md-12">
                <?= $form->field($model, 'case_id')->dropDownList($casesList, [
                    'prompt' => 'Select Associated Case File',
                    'class' => 'form-select form-select-lg fs-6' // Styles dropdown sizes uniformly
                ])->label('Linked Case File') ?>
            </div>
        </div>

        <!-- Section 2: Item Specifications -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Item Specifications</h5>
        <div class="row mb-4">
            <!-- Splits the classification from the detailed description -->
            <div class="col-md-12 mb-3">
                <?= $form->field($model, 'type')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'e.g. Weapon, Digital Device, Documentation, Narcotics...'
                ])->label('Evidence Type / Classification') ?>
            </div>
            
            <div class="col-md-12">
                <?= $form->field($model, 'description')->textarea([
                    'rows' => 4,
                    'placeholder' => 'Provide a detailed description of the item including serial numbers, color, condition, and packaging markings...',
                    'class' => 'form-control form-control-lg fs-6'
                ]) ?>
            </div>
        </div>

        <!-- Section 3: Storage & Chain of Custody -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Storage & Chain of Custody</h5>
        <div class="row mb-4">
            <div class="col-md-6">
                <?= $form->field($model, 'storage_location')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'e.g. Locker B-14, Vault 2...'
                ]) ?>
            </div>

            <div class="col-md-6">
                <!-- Swapped default text box to a native browser datepicker -->
                <?= $form->field($model, 'date_collected')->textInput([
                    'type' => 'date',
                ]) ?>
            </div>

            <div class="col-md-6 mt-3">
                <?= $form->field($model, 'collected_by')->dropDownList($officersList, [
                    'prompt' => 'Select Collecting Officer',
                    'class' => 'form-select form-select-lg fs-6'
                ])->label('Collecting Officer') ?>
            </div>

            <div class="col-md-6 mt-3">
                <?= $form->field($model, 'status')->dropDownList([ 
                    'stored' => 'Stored', 
                    'destroyed' => 'Destroyed', 
                ], [
                    'prompt' => 'Select Storage Status',
                    'class' => 'form-select form-select-lg fs-6'
                ])->label('Item Status') ?>
            </div>
        </div>

        <!-- Submission Controls -->
        <div class="form-group mt-3 d-flex justify-content-end gap-2">
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-light btn-lg px-4 fs-6']) ?>
            <?= Html::submitButton('Save Evidence Log', ['class' => 'btn btn-primary btn-lg px-5 fs-6']) ?>
        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>