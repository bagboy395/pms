<?php

/** @var yii\web\View $this */
/** @var \yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\ContactForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;
use yii\captcha\Captcha;

$this->title = 'Contact the Precinct';

// Configure navigation trail: Home > Contact the Precinct
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-contact container py-4">

    <!-- Header Block -->
    <div class="mb-5">
        <?= Html::a('← Back to Portal', ['/site/index'], ['class' => 'text-decoration-none text-muted small fw-semibold']) ?>
        <h1 class="h2 mt-2 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted small mb-0">Have an administrative question, business inquiry, or feedback? Send our support division a direct message.</p>
    </div>

    <div class="row g-4">
        
        <!-- Left Column: The Contact Form (7/12 layout space) -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4 rounded-4">
                
                <h5 class="text-primary mb-3 border-bottom pb-2">✉️ Send a Message</h5>

                <?php $form = ActiveForm::begin([
                    'id' => 'contact-form',
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'form-label fw-semibold text-secondary small'],
                        'inputOptions' => ['class' => 'form-control form-control-lg fs-6'],
                        'errorOptions' => ['class' => 'invalid-feedback d-block'],
                    ],
                ]); ?>

                <!-- Grid Row 1: Sender Identification details -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <?= $form->field($model, 'name')->textInput([
                            'autofocus' => true,
                            'placeholder' => 'Your full name'
                        ])->label('Your Name') ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'email')->textInput([
                            'type' => 'email',
                            'placeholder' => 'your.email@example.com'
                        ])->label('Email Address') ?>
                    </div>
                </div>

                <!-- Subject Field -->
                <div class="mb-3">
                    <?= $form->field($model, 'subject')->textInput([
                        'placeholder' => 'What is your message regarding?'
                    ])->label('Subject / Inquiry Type') ?>
                </div>

                <!-- Message Body Field -->
                <div class="mb-4">
                    <?= $form->field($model, 'body')->textarea([
                        'rows' => 5,
                        'placeholder' => 'Write your message details here in full...'
                    ])->label('Detailed Message') ?>
                </div>

                <!-- Cleaned Up Captcha Verification Block -->
                <div class="mb-4">
                    <?= $form->field($model, 'verifyCode')->widget(Captcha::class, [
                        'template' => '
                            <div class="row g-3 align-items-center">
                                <div class="col-auto">
                                    <div class="border rounded bg-light p-1" style="cursor: pointer;" title="Click to refresh image">
                                        {image}
                                    </div>
                                </div>
                                <div class="col">
                                    {input}
                                </div>
                            </div>
                        ',
                        'options' => [
                            'class' => 'form-control form-control-lg fs-6',
                            'placeholder' => 'Type the security code shown on the left'
                        ]
                    ])->label('Security Verification') ?>
                </div>

                <!-- Submit Control Button -->
                <div class="form-group d-flex justify-content-end">
                    <?= Html::submitButton('Send Message', [
                        'class' => 'btn btn-primary btn-lg px-5 fs-6 fw-semibold rounded-3', 
                        'name' => 'contact-button'
                    ]) ?>
                </div>

                <?php ActiveForm::end(); ?>

            </div>
        </div>

        <!-- Right Column: Precinct Directory Sidebar (5/12 layout space) -->
        <div class="col-lg-5">
            <div class="card border-0 bg-light p-4 rounded-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <h5 class="fw-bold text-dark mb-4">🏛️ Headquarters Directory</h5>
                    
                    <!-- Detail 1: Address -->
                    <div class="d-flex gap-3 mb-4">
                        <span class="fs-4 text-primary">📍</span>
                        <div>
                            <strong class="d-block text-dark small">Command Center Address</strong>
                            <span class="text-secondary small">Central Administrative Precinct, Sector 4, Cameroon</span>
                        </div>
                    </div>

                    <!-- Detail 2: Hotline -->
                    <div class="d-flex gap-3 mb-4">
                        <span class="fs-4 text-success">📞</span>
                        <div>
                            <strong class="d-block text-dark small">Administrative Hotline</strong>
                            <span class="text-secondary small">09:00 - 17:00 (Mon - Fri) <br> <span class="fw-semibold text-success">+237 600 000 000</span></span>
                        </div>
                    </div>

                    <!-- Detail 3: Official Email -->
                    <div class="d-flex gap-3 mb-4">
                        <span class="fs-4 text-info">✉️</span>
                        <div>
                            <strong class="d-block text-dark small">Sector Email</strong>
                            <span class="text-secondary small">registry@pms-system.gov</span>
                        </div>
                    </div>
                </div>

                <!-- System Notice Block -->
                <div class="border-top pt-3 mt-4">
                    <p class="text-muted small mb-0 lh-base">
                        🔒 <strong>Encrypted Submission:</strong> Submissions routed through this contact panel are encrypted and checked by precinct systems analysts. Do not transmit classified, secret, or highly sensitive judicial data via this form.
                    </p>
                </div>
            </div>
        </div>

    </div>

</div>