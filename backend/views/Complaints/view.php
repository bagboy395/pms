<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Complaints $model */

// 1. Establish a descriptive, human-friendly title
$complainantName = $model->full_name ?: 'Anonymous Complainant';
$this->title = 'Complaint Ticket: ' . $complainantName;

// 2. Configure breadcrumb navigation links
$this->params['breadcrumbs'][] = ['label' => 'Complaints Registry', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Complaint Details';

// Register Yii2 assets for handling standard delete confirmation popups
\yii\web\YiiAsset::register($this);
?>
<div class="complaints-view container-fluid py-4">

    <!-- Header Block: Aligns Title metadata and action controls side-by-side -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">
                Registered under File Reference: 
                <!-- Display the internal primary key ID in a clean reference badge -->
                <span class="badge bg-secondary text-white rounded px-2.5 py-1 small fs-7">
                    Complaint Record #<?= Html::encode($model->id) ?>
                </span>
            </p>
        </div>
        
        <!-- Record Management Control Buttons -->
        <div class="d-flex gap-2 mt-3 mt-md-0">
            <?= Html::a('Edit Entry Log', ['update', 'id' => $model->id], ['class' => 'btn btn-primary px-4']) ?>
            
            <?= Html::a('Delete Record', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger px-4',
                'data' => [
                    'confirm' => 'Are you absolutely sure you want to permanently delete this complaint record? This action cannot be undone.',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <!-- Main DetailView Card Wrapper -->
    <div class="card border-0 shadow-sm p-4">
        
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-striped table-hover detail-view align-middle mb-0'],
            'attributes' => [
                'id',
                'full_name',
                
                // Formats contact fields gracefully, showing a placeholder if left blank
                [
                    'attribute' => 'contact',
                    'value' => function ($model) {
                        return $model->contact ?: 'No Contact Provided';
                    }
                ],
                
                'type',
                'location',
                'description:ntext',
                
                // 3. Dynamic Status Pill mapping
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => function ($model) {
                        switch (strtolower($model->status)) {
                            case 'pending':
                                return '<span class="badge bg-warning-subtle text-warning rounded-pill px-2.5 py-1">⏳ Pending Review</span>';
                            case 'reviewed':
                                return '<span class="badge bg-info-subtle text-info rounded-pill px-2.5 py-1">🔍 Under Investigation</span>';
                            case 'resolved':
                                return '<span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1">✓ Resolved & Closed</span>';
                            default:
                                return '<span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1">' . Html::encode($model->status) . '</span>';
                        }
                    }
                ],
                
                // 4. Formats occurrence schedules and creation logs using built-in date format patterns
                'incident_date:date',
                'created_at:datetime',
            ],
        ]) ?>

    </div>

</div>