<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Evidence $model */

// 1. Set a descriptive title displaying the evidence type
$this->title = 'Evidence: ' . ($model->type ?: 'Logged Item #' . $model->id);

// 2. Set up breadcrumb navigation paths
$this->params['breadcrumbs'][] = ['label' => 'Evidence Registry', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Evidence Details';

// Loads standard Yii2 assets for jQuery events (like the delete confirmation popup)
\yii\web\YiiAsset::register($this);
?>
<div class="evidence-view container-fluid py-4">

    <!-- Header Block: Aligns Evidence details and management action items side-by-side -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">
                Logged under ID: 
                <!-- Display the primary key inside a neat reference badge -->
                <span class="badge bg-secondary text-white rounded px-2 py-1 small fs-7">
                    Record #<?= Html::encode($model->id) ?>
                </span>
                <?php if ($model->storage_location): ?>
                    <span class="ms-1 text-secondary">
                        Located in: <strong><?= Html::encode($model->storage_location) ?></strong>
                    </span>
                <?php endif; ?>
            </p>
        </div>
        
        <!-- Action Control Buttons -->
        <div class="d-flex gap-2 mt-3 mt-md-0">
            <?= Html::a('Edit Log Entry', ['update', 'id' => $model->id], ['class' => 'btn btn-primary px-4']) ?>
            
            <?= Html::a('Delete Log Entry', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger px-4',
                'data' => [
                    'confirm' => 'Are you absolutely sure you want to permanently delete this evidence log? All linked case details will be affected.',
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
                
                // 3. Dynamic Case Relation: Shows Case Number and Title instead of raw case_id
                [
                    'attribute' => 'case_id',
                    'label' => 'Linked Case File',
                    'format' => 'raw',
                    'value' => function ($model) {
                        return $model->case 
                            ? '<span class="text-dark fw-semibold">' . Html::encode($model->case->case_number . ': ' . $model->case->title) . '</span>'
                            : '<span class="text-muted italic">No Linked Case File</span>';
                    }
                ],
                
                'type',
                'description:ntext',
                'storage_location',
                
                // Formats the Date of Collection string cleanly using the built-in localized formatter
                'date_collected:date',

           
              // Dynamic Officer Relation: Using the correct, Gii-generated "collectedBy" relation
[
    'attribute' => 'collected_by',
    'label' => 'Collecting Officer',
    'format' => 'raw',
    'value' => function ($model) {
        // We call $model->collectedBy which maps to the getCollectedBy() relation method
        return $model->collectedBy 
            ? '<span class="text-dark fw-semibold">' . Html::encode($model->collectedBy->first_name . ' ' . $model->collectedBy->last_name) . ' </span><span class="badge bg-light text-secondary border">(' . Html::encode($model->collectedBy->badge_number) . ')</span>'
            : '<span class="text-muted italic">No Officer Assigned</span>';
    }
],
                // 5. Stylize Status using raw color badge output
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => function ($model) {
                        switch (strtolower($model->status)) {
                            case 'stored':
                                return '<span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1">🔒 Stored (In Vault)</span>';
                            case 'destroyed':
                                return '<span class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-1">⚠️ Destroyed</span>';
                            default:
                                return '<span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1">' . Html::encode($model->status) . '</span>';
                        }
                    }
                ],
            ],
        ]) ?>

    </div>

</div>