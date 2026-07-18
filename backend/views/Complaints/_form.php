<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Complaints $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="complaints-form">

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
        
        <!-- Section 1: Complainant Information -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Complainant Profile</h5>
        <div class="row mb-4">
            <!-- Grid Col 1: Complainant Full Name -->
            <div class="col-md-6">
                <?= $form->field($model, 'full_name')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'Enter Complainant Name (or "Anonymous")'
                ])->label('Complainant Full Name') ?>
            </div>

            <!-- Grid Col 2: Complainant Contact Information -->
            <div class="col-md-6">
                <?= $form->field($model, 'contact')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'e.g., Phone Number or Email Address'
                ])->label('Contact Details') ?>
            </div>
        </div>

        <!-- Section 2: Incident Specifications -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Incident Specifications</h5>
        <div class="row mb-4">
            <!-- Grid Col 3: Complaint Classification / Type -->
            <div class="col-md-4">
                <?= $form->field($model, 'type')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'e.g., Misconduct, Theft, Noise Complaint...'
                ])->label('Complaint Category / Type') ?>
            </div>

            <!-- Grid Col 4: Incident Location -->
            <div class="col-md-4">
                <?= $form->field($model, 'location')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'e.g., Street, Sector, Ward...'
                ]) ?>
            </div>

            <!-- Grid Col 5: Date of Occurrence (Swapped to HTML5 Native Datepicker) -->
            <div class="col-md-4">
                <?= $form->field($model, 'incident_date')->textInput([
                    'type' => 'date',
                ])->label('Date of Incident') ?>
            </div>
        </div>

        <!-- Section 3: Narrative & Status Tracking -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Narrative & Processing Status</h5>
        <div class="row mb-4">
            <!-- Detailed Description (Takes up full width row) -->
            <div class="col-12 mb-3">
                <?= $form->field($model, 'description')->textarea([
                    'rows' => 4,
                    'placeholder' => 'Provide a comprehensive breakdown of the complaint details, sequence of events, and involved parties...',
                    'class' => 'form-control form-control-lg fs-6'
                ]) ?>
            </div>

            <!-- Grid Col 6: Current Processing Status (Sleek dropdown mapping) -->
            <div class="col-md-6">
                <?= $form->field($model, 'status')->dropDownList([ 
                    'pending' => 'Pending (Under Review)', 
                    'reviewed' => 'Reviewed (Active)', 
                    'resolved' => 'Resolved (Closed)', 
                ], [
                    'prompt' => 'Select Current Status',
                    'class' => 'form-select form-select-lg fs-6'
                ])->label('Processing Status') ?>
            </div>

            <!-- Grid Col 7: Timestamp of Record Entry (HTML5 native datetime picker) -->
            <div class="col-md-6">
                <?= $form->field($model, 'created_at')->textInput([
                    'type' => 'datetime-local',
                ])->label('Record Lodged Timestamp') ?>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="form-group mt-3 d-flex justify-content-end gap-2">
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-light btn-lg px-4 fs-6']) ?>
            <?= Html::submitButton('Save Complaint Log', ['class' => 'btn btn-primary btn-lg px-5 fs-6']) ?>
        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>