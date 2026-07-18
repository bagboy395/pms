<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Cases;
use common\models\Officers;

/** @var yii\web\View $this */
/** @var backend\models\EvidenceSearch $model */
/** @var yii\widgets\ActiveForm $form */

// 1. Fetch case files and map them into a clean descriptive dropdown array
$casesList = ArrayHelper::map(
    Cases::find()->all(),
    'id',
    function ($case) {
        return $case->case_number . ': ' . $case->title;
    }
);

// 2. Fetch officers and map them to build dynamic options with full name and badge details
$officersList = ArrayHelper::map(
    Officers::find()->all(),
    'id',
    function ($officer) {
        return $officer->first_name . ' ' . $officer->last_name . ' (' . $officer->badge_number . ')';
    }
);
?>

<div class="evidence-search mb-4">

    <!-- 
      Configure ActiveForm for Searching:
      - 'action' => ['index']: Submission targets the index registry.
      - 'method' => 'get': Form fields are passed cleanly inside the browser URL.
      - We drop the {error} block because validation errors aren't displayed on search panels.
    -->
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'fieldConfig' => [
            'template' => "{label}\n{input}", // Removed {error} block to keep spacing highly compact
            'labelOptions' => ['class' => 'form-label fw-semibold text-secondary small'],
            'inputOptions' => ['class' => 'form-control'],
        ],
    ]); ?>

    <!-- Wrapping our search layout in our light-gray corporate card with soft shadowing -->
    <div class="card bg-light border-0 shadow-sm p-4">
        
        <!-- Panel Header -->
        <div class="d-flex align-items-center mb-3">
            <i class="bi bi-funnel-fill text-primary me-2"></i>
            <h5 class="mb-0 text-dark fw-bold">Filter Evidence Vault</h5>
        </div>

        <!-- Responsive Bootstrap Grid -->
        <div class="row g-3">
            
            <!-- Grid Column 1: Search by Evidence Classification Type -->
            <div class="col-md-3">
                <?= $form->field($model, 'type')->textInput(['placeholder' => 'e.g. Weapon, Digital...'])->label('Evidence Classification') ?>
            </div>

            <!-- Grid Column 2: Filter by Associated Cases (Dynamic Dropdown instead of raw case_id) -->
            <div class="col-md-3">
                <?= $form->field($model, 'case_id')->dropDownList($casesList, [
                    'prompt' => 'All Case Files',
                    'class' => 'form-select' // Bootstrap's select class ensuring proper dropdown indicators
                ])->label('Linked Case File') ?>
            </div>

            <!-- Grid Column 3: Filter by Collecting Officer (Dynamic Dropdown instead of raw collected_by) -->
            <div class="col-md-3">
                <?= $form->field($model, 'collected_by')->dropDownList($officersList, [
                    'prompt' => 'All Officers',
                    'class' => 'form-select'
                ])->label('Collecting Officer') ?>
            </div>

            <!-- Grid Column 4: Search by Storage Location Details -->
            <div class="col-md-3">
                <?= $form->field($model, 'storage_location')->textInput(['placeholder' => 'e.g. Locker B-14...']) ?>
            </div>

            <!-- Grid Column 5: Filter by Date Collected -->
            <div class="col-md-4">
                <?= $form->field($model, 'date_collected')->textInput([
                    'type' => 'date' // Converts text input to native browser calendar datepicker
                ])->label('Collection Date') ?>
            </div>

            <!-- Grid Column 6: Filter by Item Status (Clean Dropdown) -->
            <div class="col-md-4">
                <?= $form->field($model, 'status')->dropDownList([
                    'stored' => 'Stored',
                    'destroyed' => 'Destroyed',
                ], [
                    'prompt' => 'All Statuses',
                    'class' => 'form-select'
                ])->label('Item Status') ?>
            </div>

            <!-- Grid Column 7: Action Controls (Submit Search & Reset Filters) -->
            <div class="col-md-4 d-flex align-items-end gap-2">
                <!-- Submit: triggers index filter query using URL parameters -->
                <?= Html::submitButton('Search Vault', ['class' => 'btn btn-primary w-100 py-2']) ?>
                
                <!-- Reset: actual dynamic anchor link that completely clears active query parameters -->
                <?= Html::a('Clear Filters', ['index'], ['class' => 'btn btn-outline-secondary w-100 py-2']) ?>
            </div>

        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>