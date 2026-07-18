<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Officers;
use common\models\criminals;

/** @var yii\web\View $this */
/** @var common\models\Cases $model */
/** @var yii\widgets\ActiveForm $form */

// 1. Fetch all officer records from the database
$officerRecords = Officers::find()->all();

/* 
  2. Combine First Name, Last Name, and Badge Number dynamically.
  We use ArrayHelper::map with a custom anonymous callback function instead of a single column string.
  This builds a highly professional selection option: "First Last (BADGE-XXX)"
*/
$officersList = ArrayHelper::map(
    $officerRecords, 
    'id', 
    function($officer) {
        return $officer->first_name . ' ' . $officer->last_name . ' (' . $officer->badge_number . ')';
    }
);

// 2. fetch all criminals and map to a secure. human-readable dropdown label
$criminalList=ArrayHelper::map(
    criminals::find()->all(),
    'id',
    function($suspect){
        return $suspect->first_name. ''.$suspect->last_name.
        ($suspect->id_number ? '(ID:'.$suspect->id_number.')':'(No ID Filed');
}
);
?>


<div class="cases-form">

    <!-- 
      Configure ActiveForm universally:
      - We inject text padding ('form-control-lg') and custom label classes into every single child input.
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

    <!-- Wrapping everything inside our signature shadow card panel -->
    <div class="card border-0 shadow-sm p-4">
        
        <!-- Section 1: Case Identity & Assignment -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Case Identification</h5>
        <div class="row mb-4">
            <!-- 
              col-md-4 splits this row into three equal columns (4/12 width) on medium screens.
            -->
            <div class="col-md-4">
                <?= $form->field($model, 'case_number')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'e.g. CASE-2026-001'
                ]) ?>
            </div>
            
            <div class="col-md-4">
                <?= $form->field($model, 'title')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'Enter Case Title...'
                ]) ?>
            </div>

            <div class="col-md-4">
                <!-- Dropdown displaying our custom mapped Officers list -->
                <?= $form->field($model, 'officer_id')->dropDownList($officersList, [
                    'prompt' => 'Select Assigned Officer',
                    'class' => 'form-select form-select-lg fs-6' // Styles the dropdown to match the height of other inputs
                ])->label('Assigned Lead Officer') ?>
            </div>

            <!--Criminal suspect dropdown selection list-->
            <div class="col-md-12 mb-3">
                <?= $form->field($model, 'id')->dropDownList($criminalList,[
                    'prompt'=> 'Select Primary Suspect/Criminal Profile',
                    'class'=> 'form-select form-select-lg fs-6'
                ])->label('Associated Suspect')?>
            </div>
            
        </div>

        <!-- Section 2: Case Details & Description -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Investigation Narrative</h5>
        <div class="row mb-4">
            <!-- Take up the full 12 columns for a large description text box -->
            <div class="col-12">
                <?= $form->field($model, 'description')->textarea([
                    'rows' => 5,
                    'placeholder' => 'Provide a comprehensive case summary, details of the crime scene, or open investigation leads...',
                    'class' => 'form-control form-control-lg fs-6'
                ]) ?>
            </div>
        </div>

        <!-- Section 3: Status, Priority & Dates -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Status & Timeline</h5>
        <div class="row mb-4">
            <div class="col-md-3">
                <?= $form->field($model, 'status')->dropDownList([ 
                    'open' => 'Open', 
                    'closed' => 'Closed', 
                    'pending' => 'Pending', 
                ], [
                    'prompt' => 'Select Status',
                    'class' => 'form-select form-select-lg fs-6'
                ]) ?>
            </div>

            <div class="col-md-3">
                <?= $form->field($model, 'priority')->dropDownList([ 
                    'low' => 'Low', 
                    'medium' => 'Medium', 
                    'high' => 'High', 
                ], [
                    'prompt' => 'Select Priority',
                    'class' => 'form-select form-select-lg fs-6'
                ]) ?>
            </div>

            <div class="col-md-3">
                <!-- Swapped default text inputs to HTML5 Native Datepickers -->
                <?= $form->field($model, 'date_opened')->textInput([
                    'type' => 'date',
                ]) ?>
            </div>

            <div class="col-md-3">
                <?= $form->field($model, 'date_closed')->textInput([
                    'type' => 'date',
                ]) ?>
            </div>
        </div>

        <!-- Action Controls -->
        <div class="form-group mt-3 d-flex justify-content-end gap-2">
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-light btn-lg px-4 fs-6']) ?>
            <?= Html::submitButton('Save Case Profile', ['class' => 'btn btn-primary btn-lg px-5 fs-6']) ?>
        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>