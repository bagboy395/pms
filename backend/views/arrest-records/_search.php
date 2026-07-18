<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Criminals;
use common\models\Officers;
use common\models\Cases;

/** @var yii\web\View $this */
/** @var backend\models\ArrestRecordsSearch $model */
/** @var yii\widgets\ActiveForm $form */

// 1. Fetch Criminals and map to a combined label: "First Last (ID: Document)"
$criminalsList = ArrayHelper::map(
    Criminals::find()->all(),
    'id',
    function ($suspect) {
        return $suspect->first_name . ' ' . $suspect->last_name . 
            ($suspect->id_number ? ' (ID: ' . $suspect->id_number . ')' : ' (No ID Filed)');
    }
);

// 2. Fetch Officers and map to: "First Last (Badge)"
$officersList = ArrayHelper::map(
    Officers::find()->all(),
    'id',
    function ($officer) {
        return $officer->first_name . ' ' . $officer->last_name . ' (' . $officer->badge_number . ')';
    }
);

// 3. Fetch Cases and map to: "CaseNumber: Title"
$casesList = ArrayHelper::map(
    Cases::find()->all(),
    'id',
    function ($case) {
        return $case->case_number . ': ' . $case->title;
    }
);
?>

<div class="arrest-records-search mb-4">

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
            <h5 class="mb-0 text-dark fw-bold">Filter Arrest Records</h5>
        </div>

        <!-- Responsive Row Layout Grid -->
        <div class="row g-3">
            
            <!-- Grid Column 1: Filter by Suspect (Dynamic Dropdown instead of text input) -->
            <div class="col-md-4">
                <?= $form->field($model, 'criminal_id')->dropDownList($criminalsList, [
                    'prompt' => 'All Suspects',
                    'class' => 'form-select'
                ])->label('Suspect / Criminal Profile') ?>
            </div>

            <!-- Grid Column 2: Filter by Arresting Officer -->
            <div class="col-md-4">
                <?= $form->field($model, 'officer_id')->dropDownList($officersList, [
                    'prompt' => 'All Officers',
                    'class' => 'form-select'
                ])->label('Arresting Officer') ?>
            </div>

            <!-- Grid Column 3: Filter by Linked Case File -->
            <div class="col-md-4">
                <?= $form->field($model, 'case_id')->dropDownList($casesList, [
                    'prompt' => 'All Case Files',
                    'class' => 'form-select'
                ])->label('Linked Case File') ?>
            </div>

            <!-- Grid Column 4: Search by Specific Charges -->
            <div class="col-md-4">
                <?= $form->field($model, 'charges')->textInput(['placeholder' => 'e.g. Theft, Robbery...'])->label('Charges Filed') ?>
            </div>

            <!-- Grid Column 5: Search by Arrest Location -->
            <div class="col-md-4">
                <?= $form->field($model, 'location')->textInput(['placeholder' => 'Search location...']) ?>
            </div>

            <!-- Grid Column 6: Filter by Arrest Date -->
            <div class="col-md-4">
                <?= $form->field($model, 'arrest_date')->textInput([
                    'type' => 'date' // Native calendar popover widget
                ])->label('Arrest Date') ?>
            </div>

            <!-- Grid Column 7: Action Form Controls -->
            <div class="col-12 d-flex justify-content-end gap-2 mt-3">
                <!-- Reset: actual dynamic anchor link that completely clears active query parameters -->
                <?= Html::a('Clear Filters', ['index'], ['class' => 'btn btn-outline-secondary px-4 py-2']) ?>
                
                <!-- Submit: triggers index filter query using URL parameters -->
                <?= Html::submitButton('Search Registry', ['class' => 'btn btn-primary px-5 py-2']) ?>
            </div>

        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>