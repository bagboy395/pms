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
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h1 class="h3 mb-3 fw-bold text-center"><?= Html::encode($this->title) ?></h1>
                
                <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

                    <?= $form->field($model, 'email')->textInput(['autofocus' => true, 'class' => 'form-control form-control-lg']) ?>

                    <?= $form->field($model, 'password')->passwordInput(['class' => 'form-control form-control-lg']) ?>

                    <?= $form->field($model, 'rememberMe')->checkbox(['class' => 'form-check-input']) ?>

                    <div class="d-grid mt-4">
                        <?= Html::submitButton('Login', ['class' => 'btn btn-primary btn-lg', 'name' => 'login-button']) ?>
                    </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>