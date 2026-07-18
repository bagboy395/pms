<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Cases;
use common\models\Officers;

/** @var yii\web\View $this */
/** @var common\models\Incidents $model */
/** @var yii\widgets\ActiveForm $form */

// 1. Fetch case files and build a composite name option: "CASE_NUMBER: TITLE"
$casesRecords = Cases::find()->all();
$casesList = ArrayHelper::map(
    $casesRecords,
    'id',
    function ($case) {
        return $case->case_number . ': ' . $case->title;
    }
);

// 2. Fetch officers and construct a clean option containing full names and badges
$officerRecords = Officers::find()->all();
$officersList = ArrayHelper::map(
    $officerRecords,
    'id',
    function ($officer) {
        return $officer->first_name . ' ' . $officer->last_name . ' (' . $officer->badge_number . ')';
    }
);
?>

<div class="incidents-form">

    <!-- 
      Configure universal ActiveForm parameters:
      - We inject input padding ('form-control-lg') and custom layout spacing classes universally.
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

    <!-- Wrapper inside our standard white shadow-sm corporate card -->
    <div class="card border-0 shadow-sm p-4">
        
        <!-- Section 1: Relational Connections -->
        <h5 class="text-primary mb-3 border-bottom pb-2">System Connections</h5>
        <div class="row mb-4">
            <!-- col-md-6 splits this row into two equal halves (50% width) on desktops -->
            <div class="col-md-6">
                <?= $form->field($model, 'case_id')->dropDownList($casesList, [
                    'prompt' => 'Select Associated Case File',
                    'class' => 'form-select form-select-lg fs-6' // Styles dropdowns to match the input form height
                ])->label('Linked Case File') ?>
            </div>
            
            <div class="col-md-6">
                <?= $form->field($model, 'officer_id')->dropDownList($officersList, [
                    'prompt' => 'Select Reporting Officer',
                    'class' => 'form-select form-select-lg fs-6'
                ])->label('Reporting Officer') ?>
            </div>
        </div>

        <!-- Section 2: Incident Metadata -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Incident Details</h5>
        <div class="row mb-4">
            <div class="col-md-4">
                <?= $form->field($model, 'type')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'e.g. Theft, Assault, Trespassing...'
                ])->label('Incident Classification') ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($model, 'location')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'Enter specific location or address'
                ]) ?>
            </div>

            <div class="col-md-4">
                <!-- Convert default text box into a native calendar picker widget -->
                <?= $form->field($model, 'incident_date')->textInput([
                    'type' => 'date',
                ]) ?>
            </div>
        </div>

        <!-- Section 3: Incident Log Narrative -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Narrative Report</h5>
        <div class="row mb-4">
            <!-- Set description textarea to occupy the full row for better visibility -->
            <div class="col-12">
                <?= $form->field($model, 'description')->textarea([
                    'rows' => 5,
                    'placeholder' => 'Write a comprehensive report describing the chronological chain of events, eyewitness accounts, or officer findings at the scene...',
                    'class' => 'form-control form-control-lg fs-6'
                ]) ?>
            </div>
        </div>

        <!-- Submission Buttons -->
        <div class="form-group mt-3 d-flex justify-content-end gap-2">
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-light btn-lg px-4 fs-6']) ?>
            <?= Html::submitButton('Save Incident Log', ['class' => 'btn btn-primary btn-lg px-5 fs-6']) ?>
        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>