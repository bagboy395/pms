<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'About the Department';

// Breadcrumb trail navigation: Home > About the Department
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-about container py-4">

    <!-- Section 1: Page Header and Back Navigation -->
    <div class="mb-5">
        <?= Html::a('← Back to Portal', ['/site/index'], ['class' => 'text-decoration-none text-muted small fw-semibold']) ?>
        <h1 class="h2 mt-2 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted small mb-0">Learn about our foundational principles, structural resources, and public security commitments.</p>
    </div>

    <!-- Section 2: Department Metrics (Operational Trust Counters) -->
    <div class="row g-3 mb-5 text-center">
        <!-- Metric 1 -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3 rounded-3 bg-light">
                <h3 class="fw-bold text-primary mb-1">100%</h3>
                <p class="text-secondary small mb-0 fw-medium">Secure Encryption</p>
            </div>
        </div>
        <!-- Metric 2 -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3 rounded-3 bg-light">
                <h3 class="fw-bold text-success mb-1">24/7</h3>
                <p class="text-secondary small mb-0 fw-medium">Active Monitoring</p>
            </div>
        </div>
        <!-- Metric 3 -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3 rounded-3 bg-light">
                <h3 class="fw-bold text-info mb-1">&lt; 10m</h3>
                <p class="text-secondary small mb-0 fw-medium">Response Time Target</p>
            </div>
        </div>
        <!-- Metric 4 -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3 rounded-3 bg-light">
                <h3 class="fw-bold text-dark mb-1">15+</h3>
                <p class="text-secondary small mb-0 fw-medium">Regional Sectors</p>
            </div>
        </div>
    </div>

    <!-- Section 3: Pillars Layout Grid -->
    <div class="row g-4 mb-5">
        <!-- Column 1: Core Mission -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-3 p-2.5 mb-3" style="width: fit-content;">
                    <span class="fs-4">🛡️</span>
                </div>
                <h4 class="fw-bold text-dark mb-2">Our Mission</h4>
                <p class="text-secondary small lh-lg mb-0">
                    To uphold the rule of law, preserve public order, and ensure civil peace through transparent reporting pipelines, collaborative policing frameworks, and highly secure digital reporting management structures.
                </p>
            </div>
        </div>

        <!-- Column 2: Public Transparency -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
                <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-3 p-2.5 mb-3" style="width: fit-content;">
                    <span class="fs-4">⚖️</span>
                </div>
                <h4 class="fw-bold text-dark mb-2">Public Accountability</h4>
                <p class="text-secondary small lh-lg mb-0">
                    We believe public safety is built on deep institutional trust. By giving citizens the tools to file records and track live progress directly, we ensure every complaint is documented and investigated with complete accountability.
                </p>
            </div>
        </div>
    </div>

    <!-- Section 4: Secure Data Transparency Banner -->
    <div class="card border-0 bg-dark text-white p-4 rounded-4 position-relative overflow-hidden shadow-sm">
        <div class="position-relative z-1">
            <h5 class="fw-bold text-white mb-2">🔒 Privacy & System Compliance</h5>
            <p class="text-muted-white small lh-lg mb-0" style="color: #cbd5e1; max-width: 800px;">
                This system operates under strict regional data protection guidelines. Personal details provided during public complaint submission are accessible only to authenticated officers assigned directly to investigate the incident. Logs are archived securely in compliance with administrative records laws.
            </p>
        </div>
    </div>

</div>