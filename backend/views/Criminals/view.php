<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Criminals $model */

// 1. Set a descriptive full name title for the browser and layout headers
$fullName = $model->first_name . ' ' . $model->last_name;
$this->title = 'Profile Dossier: ' . $fullName;

// 2. Configure navigation breadcrumbs
$this->params['breadcrumbs'][] = ['label' => 'Criminals', 'url' => ['index']];
$this->params['breadcrumbs'][] = $fullName;

// Register standard Yii asset packages for confirm popups on actions
\yii\web\YiiAsset::register($this);
?>
<div class="criminals-view container-fluid py-4">

    <!-- Header Block: Aligns Name and Dossier controls horizontally -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">
                National Identity ID: 
                <!-- Display government ID in a clean, high-contrast dark badge -->
                <span class="badge bg-dark text-white rounded px-2.5 py-1 fw-semibold">
                    <?= Html::encode($model->id_number ?: 'NOT FILED') ?>
                </span>
            </p>
        </div>
        
        <!-- Record Modification Options -->
        <div class="d-flex gap-2 mt-3 mt-md-0">
            <?= Html::a('Update Dossier', ['update', 'id' => $model->id], ['class' => 'btn btn-primary px-4']) ?>
            
            <?= Html::a('Delete Profile', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger px-4',
                'data' => [
                    'confirm' => 'Are you absolutely sure you want to delete this profile? All historic arrest record relations linked to this suspect will be affected.',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <!-- Dossier Card Wrapper -->
    <div class="card border-0 shadow-sm p-4 mb-4">
        
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-striped table-hover detail-view align-middle mb-0'],
            'attributes' => [
                'id',
                'first_name',
                'last_name',
                
                // Formats the Date of Birth string cleanly
                'dob:date',
                
                // Capitalize gender outputs gracefully
                [
                    'attribute' => 'gender',
                    'value' => function ($model) {
                        return ucfirst($model->gender ?: 'Not Specified');
                    }
                ],
                'nationality',
                'id_number',
                
                // 3. Status Badge logic: color-coded dynamically based on the active tracking status
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => function ($model) {
                        $status = strtolower($model->status);
                        switch ($status) {
                            case 'active':
                                return '<span class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-1">⚠️ Active (At Large)</span>';
                            case 'incarcerated':
                                return '<span class="badge bg-dark-subtle text-dark rounded-pill px-2.5 py-1">🔒 Incarcerated</span>';
                            case 'released':
                                return '<span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1">✓ Released</span>';
                            default:
                                return '<span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1">' . Html::encode($model->status) . '</span>';
                        }
                    }
                ],
                
                // Localized system creation date formatter
                'created_at:datetime',
            ],
        ]) ?>

    </div>

    <!-- Related Arrest Records Card Block -->
    <div class="card border-0 shadow-sm p-4 mb-4">
        
        <!-- Block Header -->
        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
            <div>
                <h4 class="mb-0 text-secondary fw-semibold fs-5">Active Arrest Logs & Records</h4>
                <p class="text-muted small mb-0">Chronological list of processing charges logged against this individual.</p>
            </div>
            <!-- Custom action shortcut to create a new arrest entry directly for this criminal -->
            <?= Html::a('<i class="bi bi-plus-circle me-1"></i> Log New Arrest', ['/arrest-records/create', 'criminal_id' => $model->id], ['class' => 'btn btn-primary btn-sm px-3']) ?>
        </div>

        <!-- Conditional check: If no records exist in the joined table relationship -->
        <?php if (empty($model->arrestRecords)): ?>
            <div class="text-center py-4">
                <i class="bi bi-shield-slash text-muted fs-2 d-block mb-2"></i>
                <p class="text-muted mb-0 italic">No historical arrest records found in the registry for this suspect.</p>
            </div>
        <?php else: ?>
            <!-- Flush list group keeping card columns aligned cleanly -->
            <div class="list-group list-group-flush">
                <?php foreach($model->arrestRecords as $arrest): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                        <div class="d-flex align-items-center">
                            <!-- Icon indicator showing charge scale -->
                            <div class="bg-light rounded p-2.5 me-3 text-secondary">
                                <i class="bi bi-file-earmark-text-fill fs-5"></i>
                            </div>
                            <div>
                                <!-- Highlight charges in clean bold typography -->
                                <span class="fw-bold text-dark d-block mb-1 fs-6"><?= Html::encode($arrest->charges) ?></span>
                                <small class="text-muted">Status: Logged and processed</small>
                            </div>
                        </div>
                        <!-- Format the timestamp using Yii native formatter -->
                        <span class="badge bg-light text-secondary border px-2.5 py-1.5 fw-semibold small">
                            <?= Yii::$app->formatter->asDate($arrest->arrest_date) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div>