<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\ComplaintsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="complaints-search mb-4">

    <!-- 
      Configure ActiveForm for GET parameter submissions:
      - 'action' => ['index'] targets your master list page.
      - We drop the {error} block from fieldConfig for a tighter horizontal layout.
    -->
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'fieldConfig' => [
            'template' => "{label}\n{input}", // Removed {error} block for compact filter placement
            'labelOptions' => ['class' => 'form-label fw-semibold text-secondary small'],
            'inputOptions' => ['class' => 'form-control'],
        ],
    ]); ?>

    <!-- Wrapper inside our signature light-gray panel with soft shadowing -->
    <div class="card bg-light border-0 shadow-sm p-4">
        
        <!-- Search Panel Header -->
        <div class="d-flex align-items-center mb-3">
            <i class="bi bi-funnel-fill text-primary me-2"></i>
            <h5 class="mb-0 text-dark fw-bold">Filter Complaint Logs</h5>
        </div>

        <!-- Bootstrap Responsive Row Layout Grid -->
        <div class="row g-3">
            
            <!-- Grid Column 1: Search by Complainant Name -->
            <div class="col-md-3">
                <?= $form->field($model, 'full_name')->textInput(['placeholder' => 'Complainant name...']) ?>
            </div>

            <!-- Grid Column 2: Search by Complaint Category/Type -->
            <div class="col-md-3">
                <?= $form->field($model, 'type')->textInput(['placeholder' => 'Category type...'])->label('Complaint Category') ?>
            </div>

            <!-- Grid Column 3: Search by Incident Location -->
            <div class="col-md-3">
                <?= $form->field($model, 'location')->textInput(['placeholder' => 'Incident location...']) ?>
            </div>

            <!-- Grid Column 4: Filter by System Status (Dynamic select dropdown mapping) -->
            <div class="col-md-3">
                <?= $form->field($model, 'status')->dropDownList([
                    'pending' => 'Pending (Under Review)',
                    'reviewed' => 'Reviewed (Active)',
                    'resolved' => 'Resolved (Closed)',
                ], [
                    'prompt' => 'All Statuses',
                    'class' => 'form-select'
                ])->label('Processing Status') ?>
            </div>

            <!-- Grid Column 5: Filter by Incident Occurrence Date -->
            <div class="col-md-4">
                <?= $form->field($model, 'incident_date')->textInput([
                    'type' => 'date' // Native HTML5 browser date picker widget
                ])->label('Date of Incident') ?>
            </div>

            <!-- Grid Column 6: Action Form Controls -->
            <div class="col-md-8 d-flex align-items-end justify-content-md-end gap-2">
                <!-- Clear Filters: completely removes GET query parameters from the URL and reloads -->
                <?= Html::a('Clear Filters', ['index'], ['class' => 'btn btn-outline-secondary px-4 py-2']) ?>
                
                <!-- Submit Search: compiles criteria into URL query string and filters primary table -->
                <?= Html::submitButton('Filter Complaints', ['class' => 'btn btn-primary px-5 py-2']) ?>
            </div>

        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>