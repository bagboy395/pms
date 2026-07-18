<?php
/** @var yii\web\View $this */
use yii\bootstrap5\Html;

$this->title = 'PMS Dashboard';
?>

<div class="site-index container py-5">
    
    <!-- Hero Header -->
     
    <div class="text-center mb-5"> <div class="text-center">
                <?= Html::img('@web/PMS blue.png', ['style'=>'width:200px;'])?> <!-- adding logo here-->    
            </div>
        <p class="lead text-secondary">Welcome, <?= !Yii::$app->user->isGuest ? Yii::$app->user->identity->name : 'Officer' ?>. Manage and track complaints efficiently.</p>
    </div>

    <!-- Dashboard Cards -->
    <div class="row justify-content-center g-4">
        
        <!-- Complaint Submission Card -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4 text-center">
                <div class="fs-1 mb-3">📝</div>
                <h3 class="h4">File a Complaint</h3>
                <p class="text-secondary">Register a new official complaint into the system for immediate review.</p>
                <div class="mt-auto">
                    <?= Html::a('File New Complaint', ['complaints/create'], ['class' => 'btn btn-primary btn-lg w-100 rounded-3']) ?>
                </div>
            </div>
        </div>

        <!-- Complaint Tracking Card -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4 text-center">
                <div class="fs-1 mb-3">🔍</div>
                <h3 class="h4">Track Status</h3>
                <p class="text-secondary">Enter your unique complaint reference ID to view the latest status updates.</p>
                <div class="mt-auto">
                    <?= Html::a('Track Complaint', ['complaints/index'], ['class' => 'btn btn-outline-primary btn-lg w-100 rounded-3']) ?>
                </div>
            </div>
        </div>

    </div>
</div>