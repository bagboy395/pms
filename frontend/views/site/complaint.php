<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Complaints $model */
/** @var yii\widgets\ActiveForm $form */

$this->title = 'Submit a Public Complaint';
?>

<div class="site-complaint container py-4">

    <!-- Header back navigation and Title -->
    <div class="mb-4">
        <?= Html::a('← Back to Home', ['/site/index'], ['class' => 'text-decoration-none text-muted small fw-semibold']) ?>
        <h1 class="h3 mt-2 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted small mb-0">Your report will be securely transmitted to our administrative registry desk for review.</p>
    </div>

    <div class="row g-4">
        
        <!-- Left Column: The Form itself (Takes up 8/12 grid spaces) -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 rounded-4">

                <?php $form = ActiveForm::begin([
                    'options' => ['class' => 'needs-validation'],
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'form-label fw-semibold text-secondary small'],
                        'inputOptions' => ['class' => 'form-control form-control-lg fs-6'],
                        'errorOptions' => ['class' => 'invalid-feedback d-block'],
                    ],
                ]); ?>

                <!-- Section 1: Complainant Profile details -->
                <h5 class="text-primary mb-3 border-bottom pb-2">1. Your Information</h5>
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <?= $form->field($model, 'full_name')->textInput([
                            'maxlength' => true,
                            'placeholder' => 'Enter your full name (or leave empty for anonymous)'
                        ])->label('Full Name') ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <?= $form->field($model, 'contact')->textInput([
                            'maxlength' => true,
                            'placeholder' => 'Phone number or email address'
                        ])->label('Contact Details') ?>
                    </div>
                </div>

                <!-- Section 2: Incident Parameters -->
                <h5 class="text-primary mb-3 border-bottom pb-2">2. Incident Specifications</h5>
                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <?= $form->field($model, 'type')->textInput([
                            'maxlength' => true,
                            'placeholder' => 'e.g., Noise, Theft, Harassment'
                        ])->label('Complaint Type') ?>
                    </div>
                    <div class="col-md-4 mb-3">
                        <?= $form->field($model, 'location')->textInput([
                            'maxlength' => true,
                            'placeholder' => 'e.g., Street name, neighborhood'
                        ])->label('Location of Occurrence') ?>
                    </div>
                    <div class="col-md-4 mb-3">
                        <!-- Swapped to a native HTML5 calendar control -->
                        <?= $form->field($model, 'incident_date')->textInput([
                            'type' => 'date'
                        ])->label('Date of Incident') ?>
                    </div>
                </div>

                <!-- Section 3: Descriptive Narrative -->
                <h5 class="text-primary mb-3 border-bottom pb-2">3. Narrative & Summary</h5>
                <div class="row mb-4">
                    <div class="col-12">
                        <?= $form->field($model, 'description')->textarea([
                            'rows' => 5,
                            'placeholder' => 'Please provide a clear and detailed account of the incident, including any specific details or actions taken...',
                            'class' => 'form-control form-control-lg fs-6'
                        ])->label('Detailed Statement') ?>
                    </div>
                </div>

                <!-- Action Button Controls -->
                <div class="form-group mt-3 d-flex justify-content-end gap-2">
                    <?= Html::a('Cancel', ['/site/index'], ['class' => 'btn btn-light btn-lg px-4 fs-6']) ?>
                    <?= Html::submitButton('Submit Official Complaint', ['class' => 'btn btn-primary btn-lg px-5 fs-6']) ?>
                </div>

                <?php ActiveForm::end(); ?>

            </div>
        </div>

        <!-- Right Column: Sidebar with submission rules and reassurance (Takes up 4/12 spaces) -->
        <div class="col-lg-4">
            <div class="card border-0 bg-light p-4 rounded-4 h-100">
                <div class="mb-4">
                    <h5 class="fw-bold text-dark mb-3">⚠️ Guidelines</h5>
                    <ul class="list-unstyled text-secondary small lh-lg">
                        <li class="mb-2">🔒 <strong>Data Security:</strong> All information submitted is transmitted using safe encrypted networks.</li>
                        <li class="mb-2">👤 <strong>Anonymous Reports:</strong> You can choose to leave the "Full Name" field empty if you wish to remain anonymous.</li>
                        <li class="mb-2">🔍 <strong>Tracking:</strong> Upon submission, your ticket will receive a unique tracking reference token so you can check its active progress.</li>
                    </ul>
                </div>
                
                <div class="border-top pt-3">
                    <p class="text-muted small mb-0">
                        Please review all typed entries carefully before submitting. Intentionally filing false statements is a punishable offence.
                    </p>
                </div>
            </div>
        </div>

    </div>

</div>