<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Create an Account';

// Configure navigation trail: Home -> Create an Account
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-signup container py-5">
    
    <!-- Outer row utilizing flexbox centering utilities to place the form directly in the center -->
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            
            <!-- Standard back navigation node -->
            <div class="mb-3 text-start">
                <?= Html::a('← Back to Portal', ['/site/index'], ['class' => 'text-decoration-none text-muted small fw-semibold']) ?>
            </div>

            <!-- Main Account Creation Shadow Panel Card -->
            <div class="card border-0 shadow-sm rounded-4 p-4 p-sm-5">
                
                <!-- Card Header Layout Block -->
                <div class="text-center mb-4">
                    <?=Html::img('@web/P shield blue.png', ['alt' => 'PMS Logo', 'style' => 'height:66px; width:66px;'])?>
                    <h2 class="h4 fw-bold text-dark mb-1"><?= Html::encode($this->title) ?></h2>
                    <p class="text-secondary small">Register your account to track file submissions and access public police registry logs securely.</p>
                </div>

                <?php $form = ActiveForm::begin([
                    'id' => 'form-signup',
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'form-label fw-semibold text-secondary small'],
                        'inputOptions' => ['class' => 'form-control form-control-lg fs-6'],
                        'errorOptions' => ['class' => 'invalid-feedback d-block'],
                    ],
                ]); ?>

                <!-- Field: Email -->
                <div class="mb-3">
                    <?= $form->field($model, 'email')->textInput([
                        'type' => 'email',
                        'placeholder' => 'your.email@example.com'
                    ])->label('Email Address') ?>
                </div>

                <!-- Field: Name -->
                <div class="mb-3">
                    <?= $form->field($model, 'name')->textInput([
                        'autofocus' => true,
                        'placeholder' => 'John Doe'
                    ])->label('Your Name') ?>
                </div>

                <!-- Field: Password -->
                <div class="mb-4">
                    <?= $form->field($model, 'password')->passwordInput([
                        'placeholder' => 'Create a strong, secure password'
                    ])->label('Password') ?>
                </div>

                <!-- Submit Button -->
                <div class="form-group mb-3">
                    <?= Html::submitButton('Create Secure Account', [
                        'class' => 'btn btn-primary btn-lg w-100 rounded-3 fs-6 fw-semibold py-2.5', 
                        'name' => 'signup-button'
                    ]) ?>
                </div>

                <!-- Alternative Link -->
                <div class="text-center mt-4 pt-3 border-top">
                    <span class="text-secondary small">Already have an account registered?</span> <br>
                    <?= Html::a('Sign In to Account', ['/site/login'], ['class' => 'text-primary small fw-semibold text-decoration-none']) ?>
                </div>

                <?php ActiveForm::end(); ?>

            </div>

            <!-- Footer Compliance Notice Marker -->
            <p class="text-center text-muted small mt-4 mb-0" style="font-size: 0.8rem;">
                🔒 Account details are encrypted dynamically. Never share your security access codes with anyone.
            </p>

        </div>
    </div>

</div>