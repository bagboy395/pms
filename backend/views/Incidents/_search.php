<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Cases;
use common\models\Officers;

/** @var yii\web\View $this */
/** @var backend\models\IncidentsSearch $model */
/** @var yii\widgets\ActiveForm $form */

// 1. Map all Case Files to a dropdown array so users can search by friendly case titles
$casesList = ArrayHelper::map(
    Cases::find()->all(),
    'id',
    function ($case) {
        return $case->case_number . ': ' . $case->title;
    }
);

// 2. Map all Officers to a dropdown array so users can search by officer names
$officersList = ArrayHelper::map(
    Officers::find()->all(),
    'id',
    function ($officer) {
        return $officer->first_name . ' ' . $officer->last_name . ' (' . $officer->badge_number . ')';
    }
);
?>

<div class="incidents-search mb-4">

    <!-- 
      Configure ActiveForm for GET submissions:
      - We strip out the {error} tag since validation highlights aren't used in search panels.
    -->
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'fieldConfig' => [
            'template' => "{label}\n{input}", // Exclude {error} block to maintain tight grid structure
            'labelOptions' => ['class' => 'form-label fw-semibold text-secondary small'],
            'inputOptions' => ['class' => 'form-control'],
        ],
    ]); ?>

    <!-- Wrapping our search layout in a corporate light-gray panel with soft shadowing -->
    <div class="card bg-light border-0 shadow-sm p-4">
        
        <!-- Section Icon & Title -->
        <div class="d-flex align-items-center mb-3">
            <i class="bi bi-search text-primary me-2"></i>
            <h5 class="mb-0 text-dark fw-bold">Filter Incident Reports</h5>
        </div>

        <!-- Responsive Row Layout Grid -->
        <div class="row g-3">
            
            <!-- Grid Column 1: Search by Incident Classification/Type -->
            <div class="col-md-3">
                <?= $form->field($model, 'type')->textInput(['placeholder' => 'e.g. Theft, Assault...'])->label('Incident Classification') ?>
            </div>

            <!-- Grid Column 2: Filter by Case Files (Dynamic Dropdown instead of raw case_id text box) -->
            <div class="col-md-3">
                <?= $form->field($model, 'case_id')->dropDownList($casesList, [
                    'prompt' => 'All Case Files',
                    'class' => 'form-select'
                ])->label('Linked Case File') ?>
            </div>

            <!-- Grid Column 3: Filter by Reporting Officer (Dynamic Dropdown instead of raw officer_id) -->
            <div class="col-md-3">
                <?= $form->field($model, 'officer_id')->dropDownList($officersList, [
                    'prompt' => 'All Officers',
                    'class' => 'form-select'
                ])->label('Reporting Officer') ?>
            </div>

            <!-- Grid Column 4: Search by Incident Location Address -->
            <div class="col-md-3">
                <?= $form->field($model, 'location')->textInput(['placeholder' => 'Search location...']) ?>
            </div>

            <!-- Grid Column 5: Filter by Incident Occurrence Date -->
            <div class="col-md-6">
                <?= $form->field($model, 'incident_date')->textInput([
                    'type' => 'date' // Native calendar popover widget
                ])->label('Occurrence Date') ?>
            </div>

            <!-- Grid Column 6: Action Form Controls -->
            <div class="col-md-6 d-flex align-items-end gap-2">
                <!-- Submit: triggers index filter query using URL parameters -->
                <?= Html::submitButton('Search Log', ['class' => 'btn btn-primary w-100 py-2']) ?>
                
                <!-- Reset: actual dynamic anchor link that completely clears active query parameters -->
                <?= Html::a('Clear Filters', ['index'], ['class' => 'btn btn-outline-secondary w-100 py-2']) ?>
            </div>

        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>