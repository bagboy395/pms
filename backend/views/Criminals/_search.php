<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Criminals $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="criminals-form">

    <!-- 
      Configure ActiveForm universally:
      - 'needs-validation' class tells Bootstrap to handle client-side validation styles.
      - We apply larger padding ('form-control-lg') and custom labels to every single child input.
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

    <!-- Wrapper inside our signature borderless shadow card -->
    <div class="card border-0 shadow-sm p-4">
        
        <!-- Section 1: Identity Profile -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Identity Profile</h5>
        <div class="row mb-4">
            <!-- Grid Col 1: First Name (takes up 50% width on medium screens and up) -->
            <div class="col-md-6">
                <?= $form->field($model, 'first_name')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'Enter First Name'
                ]) ?>
            </div>
            
            <!-- Grid Col 2: Last Name -->
            <div class="col-md-6">
                <?= $form->field($model, 'last_name')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'Enter Last Name'
                ]) ?>
            </div>
        </div>

        <!-- Section 2: Demographics & Background -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Demographics & Background</h5>
        <div class="row mb-4">
            <!-- Grid Col 3: Date of Birth (Swapped text box to an HTML5 native Datepicker) -->
            <div class="col-md-4">
                <?= $form->field($model, 'dob')->textInput([
                    'type' => 'date',
                ])->label('Date of Birth') ?>
            </div>

            <!-- Grid Col 4: Gender Dropdown -->
            <div class="col-md-4">
                <?= $form->field($model, 'gender')->dropDownList([ 
                    'male' => 'Male', 
                    'female' => 'Female', 
                    'other' => 'Other', 
                ], [
                    'prompt' => 'Select Gender',
                    'class' => 'form-select form-select-lg fs-6' // Styles dropdowns to match the input form height
                ]) ?>
            </div>

            <!-- Grid Col 5: Nationality Text Input -->
            <div class="col-md-4">
                <?= $form->field($model, 'nationality')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'e.g. Cameroonian'
                ]) ?>
            </div>
        </div>

        <!-- Section 3: Legal Identification & Status -->
        <h5 class="text-primary mb-3 border-bottom pb-2">Identification & Registry Status</h5>
        <div class="row mb-4">
            <!-- Grid Col 6: Government National ID/Passport Number -->
            <div class="col-md-6">
                <?= $form->field($model, 'id_number')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'National ID / Passport No.'
                ])->label('National ID / Document Number') ?>
            </div>

            <!-- Grid Col 7: Criminal Registry Status Dropdown -->
            <div class="col-md-6">
                <?= $form->field($model, 'status')->dropDownList([ 
                    'active' => 'Active (At Large)', 
                    'incarcerated' => 'Incarcerated', 
                    'released' => 'Released', 
                ], [
                    'prompt' => 'Select Tracking Status',
                    'class' => 'form-select form-select-lg fs-6'
                ])->label('Registry Tracking Status') ?>
            </div>
        </div>

        <!-- Action Controls -->
        <div class="form-group mt-3 d-flex justify-content-end gap-2">
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-light btn-lg px-4 fs-6']) ?>
            <?= Html::submitButton('Save Criminal Profile', ['class' => 'btn btn-primary btn-lg px-5 fs-6']) ?>
        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>