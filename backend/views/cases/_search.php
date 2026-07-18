<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Officers;

/** @var yii\web\View $this */
/** @var backend\models\CasesSearch $model */
/** @var yii\widgets\ActiveForm $form */

// 1. Fetch all officers from the database so we can search by dynamic dropdown selections
$officersList = ArrayHelper::map(
    Officers::find()->all(),
    'id',
    // Custom closure callback to construct clean select options: "First Last (BADGE-123)"
    function ($officer) {
        return $officer->first_name . ' ' . $officer->last_name . ' (' . $officer->badge_number . ')';
    }
);
?>

<div class="cases-search mb-4">

    <!-- 
      Configure ActiveForm for Searching:
      - 'action' => ['index']: Form submission triggers the index action.
      - 'method' => 'get': All search variables are passed cleanly in the browser URL.
      - We strip the validation {error} tag since validation errors are unnecessary on search grids.
    -->
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'fieldConfig' => [
            'template' => "{label}\n{input}", // Removed {error} block to save spacing footprint
            'labelOptions' => ['class' => 'form-label fw-semibold text-secondary small'],
            'inputOptions' => ['class' => 'form-control'],
        ],
    ]); ?>

    <!-- Wrapping everything in our clean corporate light-gray panel -->
    <div class="card bg-light border-0 shadow-sm p-4">
        
        <!-- Search Panel Title Row -->
        <div class="d-flex align-items-center mb-3">
            <i class="bi bi-funnel-fill text-primary me-2"></i> <!-- Styling wrapper icon -->
            <h5 class="mb-0 text-dark fw-bold">Filter Investigations & Case Files</h5>
        </div>

        <!-- Responsive Row Grid -->
        <div class="row g-3">
            
            <!-- Grid Col 1: Search by Case File Serial Number -->
            <div class="col-md-3">
                <?= $form->field($model, 'case_number')->textInput(['placeholder' => 'e.g. CASE-2026...']) ?>
            </div>

            <!-- Grid Col 2: Search by Title -->
            <div class="col-md-3">
                <?= $form->field($model, 'title')->textInput(['placeholder' => 'Keywords in title...']) ?>
            </div>

            <!-- Grid Col 3: Filter by Assigned Lead Officer (Using our dynamic relational dropdown) -->
            <div class="col-md-3">
                <?= $form->field($model, 'officer_id')->dropDownList($officersList, [
                    'prompt' => 'All Lead Officers',
                    'class' => 'form-select'
                ])->label('Lead Officer') ?>
            </div>

            <!-- Grid Col 4: Filter by Case Priority Level -->
            <div class="col-md-3">
                <?= $form->field($model, 'priority')->dropDownList([
                    'low' => 'Low',
                    'medium' => 'Medium',
                    'high' => 'High',
                ], [
                    'prompt' => 'All Priorities',
                    'class' => 'form-select'
                ]) ?>
            </div>

            <!-- Grid Col 5: Filter by Case Status -->
            <div class="col-md-4">
                <?= $form->field($model, 'status')->dropDownList([
                    'open' => 'Open',
                    'closed' => 'Closed',
                    'pending' => 'Pending',
                ], [
                    'prompt' => 'All Statuses',
                    'class' => 'form-select'
                ]) ?>
            </div>

            <!-- Grid Col 6: Filter by Opening Date -->
            <div class="col-md-4">
                <?= $form->field($model, 'date_opened')->textInput([
                    'type' => 'date' // Forces browser native date selection widget
                ]) ?>
            </div>

            <!-- Grid Col 7: Actions Layout Block (Reset and Submit Buttons) -->
            <div class="col-md-4 d-flex align-items-end gap-2">
                <!-- Submit: triggers the GET request and filters the main table grid -->
                <?= Html::submitButton('Search Registry', ['class' => 'btn btn-primary w-100 py-2']) ?>
                
                <!-- Reset: actual dynamic Yii anchor link that completely clears active query states -->
                <?= Html::a('Clear Filters', ['index'], ['class' => 'btn btn-outline-secondary w-100 py-2']) ?>
            </div>

        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>