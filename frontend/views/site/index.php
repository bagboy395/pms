<?php

use yii\helpers\Html;

/** @var yii\web\View $this */

$this->title = 'National Police Portal';
?>

<!-- Custom CSS to make our cards hover beautifully without breaking any global styles -->
<style>
    .portal-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .portal-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.1) !important;
    }
    .hero-gradient {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    }
</style>

<div class="site-index py-5">

    <!-- Section 1: Institutional Alert Banner (For real-world authenticity) -->
    <div class="container mb-4">
        <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center gap-3 p-3" role="alert">
            <span class="fs-4">🚨</span>
            <div>
                <strong class="d-block text-warning-emphasis">Non-Emergency Filing Portal</strong>
                <span class="small text-secondary">If you are experiencing an immediate emergency or are in danger, please contact local emergency responders directly.</span>
            </div>
        </div>
    </div>

    <!-- Section 2: Premium Hero Header -->
    <div class="container mb-5">
        <div class="hero-gradient text-white rounded-4 p-5 text-center shadow-sm position-relative overflow-hidden">
            <!-- Decorative Subtle Accent Lines -->
            <div class="position-absolute top-0 end-0 p-5 opacity-10">
                <i class="bi bi-shield-shaded" style="font-size: 10rem;"></i>
            </div>
            
            <div class="position-relative z-1">
                <div class="d-inline-flex align-items-center gap-2  bg-white bg-opacity-10 px-3 py-1.5 rounded-pill small">
                    <span class="text-warning">⚡</span> Secure & Direct Tracking Panel
                </div>
            <div class="text-center">
                <?= Html::img('@web/PMS white two.png', ['style'=>'width:250px;'])?> <!-- adding logo here-->    
            </div>
                
                <p class="lead text-muted-white mx-auto col-lg-8" style="color: #cbd5e1;">
                    Providing residents with a transparent and secure pipeline to file public incident reports, submit civil complaints, and monitor processing updates in real-time.
                </p>
            </div>
        </div>
    </div>

    <!-- Section 3: Dual Action Service Panel -->
    <div class="container">
        <div class="row justify-content-center g-4">
            
            <!-- Card A: File a Complaint -->
            <div class="col-md-5 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 portal-card border-top border-4 border-primary">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-3 p-3 mb-4">
                                <span class="fs-3">📝</span>
                            </div>
                            <h3 class="h4 fw-bold text-gray-800 mb-2">File a Complaint</h3>
                            <p class="text-secondary small mb-4">
                                Securely register a public incident, civil dispute, or request an investigation. Files are directly routed to the registry desk.
                            </p>
                        </div>
                        <?= Html::a('Initiate Filing →', ['/site/complaint'], [
                            'class' => 'btn btn-primary btn-lg w-100 rounded-3 fs-6 fw-semibold'
                        ]) ?>
                    </div>
                </div>
            </div>

            <!-- Card B: Track Complaint -->
            <div class="col-md-5 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 portal-card border-top border-4 border-success">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-3 p-3 mb-4">
                                <span class="fs-3">🔎</span>
                            </div>
                            <h3 class="h4 fw-bold text-gray-800 mb-2">Track Complaint Status</h3>
                            <p class="text-secondary small mb-4">
                                Check real-time progress updates, assigned tracking logs, and official remarks for an existing report using your tracking token.
                            </p>
                        </div>
                        <?= Html::a('Monitor Status →', ['/site/track'], [
                            'class' => 'btn btn-success btn-lg w-100 rounded-3 fs-6 fw-semibold text-white'
                        ]) ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Section 4: Footer / Trust Seal -->
    <div class="container mt-5 pt-4 border-top">
        <p class="text-center text-muted small mb-0">
            🔒 Protected by the Regional Information Security Agency. Data encrypted in transit.
        </p>
    </div>

</div>