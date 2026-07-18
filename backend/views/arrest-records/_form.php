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

// 1. Fetch Criminals and map to a combined label: "First Last (ID: DocumentNumber)"
$criminalsRecords = Criminals::find()->all();
$criminalsList = ArrayHelper::map(
    $criminalsRecords,
    'id',
    function ($suspect) {
        return $suspect->first_name . ' ' . $suspect->last_name . 
            ($suspect->id_number ? ' (ID: ' . $suspect->id_number . ')' : ' (No ID Filed)');
    }
);

// 2. Fetch Officers and map to: "First Last (BadgeNumber)"
$officersRecords = Officers::find()->all();
$officersList = ArrayHelper::map(
    $officersRecords,
    'id',
    function ($officer) {
        return $officer->first_name . ' ' . $officer->last_name . ' (' . $officer->badge_number . ')';
    }
);

// 3. Fetch Cases and map to: "CaseNumber: Title"
$casesRecords = Cases::find()->all();
$casesList = ArrayHelper::map(
    $casesRecords,
    'id',
    function ($case) {
        return $case->case_number . ': ' . $case->title;
    }
);
?>

<div class="arrest-records-form">

    <!-- 
      Configure ActiveForm globally:
      - We apply uniform large inputs ('form-control-lg') and custom labels.
      - Includes validation styling selectors.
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
        
        <!-- Section 1: System Connections -->
        <h5 class="text-primary mb-3 border-bottom pb-2">System Connections & Parties</h5>
        <div class="row mb-4">
            <!-- Grid Col 1: Criminal Selector (Takes 4 columns out of 12) -->
            <div class="col-md-4">
                <?= $form->field($model, 'criminal_id')->dropDownList($criminalsList, [
                    'prompt' => 'Select Criminal Profile',
                    'class' => 'form-select form-select-lg fs-6'
                ])->label('Suspect / Criminal Profile') ?>
            </div>

            <!-- Grid Col 2: Arresting Officer Selector -->
            <div class="col-md-4">
                <?= $form->field($model, 'officer_id')->dropDownList($officersList, [
                    'prompt' => 'Select Arresting Officer',
                    'class' => 'form-select form-select-lg fs-6'
                ])->label('Arresting Officer') ?>
            </div>

            <!-- Grid Col 3: Case File Selector -->
            <div class="col-md-4">
                <?= $form->field($model, 'case_id')->dropDownList($casesList, [
                    'prompt' => 'Select Linked Case',
                    'class' => 'form-select form-select-lg fs-6'
                ])->label('Linked Case File') ?>
            </div>
        </div>

        <!-- Section 2: Arrest Parameters -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Arrest Incident Parameters</h5>
        <div class="row mb-4">
            <!-- Charges input (Takes up 12 columns, placed neatly on its own row block) -->
            <div class="col-12 mb-3">
                <?= $form->field($model, 'charges')->textarea([
                    'rows' => 3,
                    'placeholder' => 'Enter official penal code violations and criminal charges (e.g. PC 211 - Armed Robbery, PC 459 - Burglary)...',
                    'class' => 'form-control form-control-lg fs-6'
                ])->label('Logged Charges') ?>
            </div>

            <!-- Grid Col 4: Date of Arrest (Native Browser Datepicker) -->
            <div class="col-md-6">
                <?= $form->field($model, 'arrest_date')->textInput([
                    'type' => 'date',
                ]) ?>
            </div>

            <!-- Grid Col 5: Location of Arrest -->
            <div class="col-md-6">
                <?= $form->field($model, 'location')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'e.g. 14th Avenue, Sector 4 Block C...'
                ]) ?>
            </div>
        </div>

        <!-- Section 3: Notes & Log narratives -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Log Narratives & Notes</h5>
        <div class="row mb-4">
            <div class="col-12">
                <?= $form->field($model, 'notes')->textarea([
                    'rows' => 4,
                    'placeholder' => 'Enter booking desk observations, item seizures, force disclosures, or miranda rights processing notes...',
                    'class' => 'form-control form-control-lg fs-6'
                ]) ?>
            </div>
        </div>

        <!-- Submission Buttons -->
        <div class="form-group mt-3 d-flex justify-content-end gap-2">
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-light btn-lg px-4 fs-6']) ?>
            <?= Html::submitButton('Save Arrest Record', ['class' => 'btn btn-primary btn-lg px-5 fs-6']) ?>
        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>