<?php
/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Login';
?>

<div class="site-login container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            
            <div class="card border-0 shadow-sm rounded-4 p-4 p-sm-5">
                
                <div class="text-center mb-4">
                    <?=Html::img('@web/P shield blue.png', ['alt' => 'PMS Logo', 'style' => 'height:66px; width:66px;'])?>
                    <h2 class="h4 fw-bold text-dark mb-1"><?= Html::encode($this->title) ?></h2>
                    <p class="text-secondary small">Enter your credentials to access the secure portal.</p>
                </div>

                <?php $form = ActiveForm::begin([
                    'id' => 'login-form',
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'form-label fw-semibold text-secondary small'],
                        'inputOptions' => ['class' => 'form-control form-control-lg fs-6'],
                        'errorOptions' => ['class' => 'invalid-feedback d-block'],
                    ],
                ]); ?>

                <div class="mb-3">
                    <?= $form->field($model, 'email')->textInput(['autofocus' => true, 'placeholder' => 'your.email@example.com'])->label('Email Address') ?>
                </div>

                <div class="mb-3">
                    <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Enter your password'])->label('Password') ?>
                </div>

                <!-- Remember Me (Only if you have an auth_key column, otherwise you can remove this) -->
                <div class="mb-4">
                    <?= $form->field($model, 'rememberMe')->checkbox(['class' => 'form-check-input']) ?>
                </div>

                <div class="form-group mb-3">
                    <?= Html::submitButton('Sign In', [
                        'class' => 'btn btn-primary btn-lg w-100 rounded-3 fs-6 fw-semibold py-2.5', 
                        'name' => 'login-button'
                    ]) ?>
                </div>

                <div class="text-center mt-4 pt-3 border-top">
                    <p class="text-secondary small mb-1">Forgot your password? <?= Html::a('Reset it here', ['site/request-password-reset'], ['class' => 'text-primary fw-semibold text-decoration-none']) ?></p>
                    <p class="text-secondary small">Don't have an account? <?= Html::a('Create one', ['site/signup'], ['class' => 'text-primary fw-semibold text-decoration-none']) ?></p>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
            
        </div>
    </div>
</div>