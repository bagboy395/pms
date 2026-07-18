<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Incidents $model */

// 1. Set a descriptive title displaying the incident type (classification)
$this->title = 'Incident: ' . ($model->type ?: 'Log Entry #' . $model->id);

// 2. Set up breadcrumb navigation paths
$this->params['breadcrumbs'][] = ['label' => 'Incidents', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Incident Details';

// Loads standard Yii2 assets for jQuery events (like the delete confirmation popup)
\yii\web\YiiAsset::register($this);
?>
<div class="incidents-view container-fluid py-4">

    <!-- Header Block: Aligns Incident details and management action items side-by-side -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">
                Logged under Database Record: 
                <!-- Display the primary key inside a neat reference badge -->
                <span class="badge bg-secondary text-white rounded px-2 py-1 small fs-7">
                    ID #<?= Html::encode($model->id) ?>
                </span>
            </p>
        </div>
        
        <!-- Action Control Buttons -->
        <div class="d-flex gap-2 mt-3 mt-md-0">
            <?= Html::a('Edit Log Entry', ['update', 'id' => $model->id], ['class' => 'btn btn-primary px-4']) ?>
            
            <?= Html::a('Delete Log Entry', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger px-4',
                'data' => [
                    'confirm' => 'Are you absolutely sure you want to permanently delete this incident log? This can impact linked case details.',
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
                // Display the raw record primary key ID for reference
                'id',
                
                // 3. Dynamic Case Relationship: Show Case Number and Title instead of raw case_id number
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

                // 4. Dynamic Officer Relationship: Concatenate full name with spaces and badge numbers
                [
                    'attribute' => 'officer_id',
                    'label' => 'Reporting Officer',
                    'format' => 'raw',
                    'value' => function ($model) {
                        return $model->officer 
                            ? '<span class="text-dark fw-semibold">' . Html::encode($model->officer->first_name . ' ' . $model->officer->last_name) . ' </span><span class="badge bg-light text-secondary border">(' . Html::encode($model->officer->badge_number) . ')</span>'
                            : '<span class="text-muted italic">No Officer Assigned</span>';
                    }
                ],
                
                // Keep Incident classification details
                'type',
                'description:ntext',
                'location',
                
                // 5. Clean Date Formatting using Yii's native localization formatter
                'incident_date:date',
                
                // Format system timestamp to display both date and exact entry time
                'created_at:datetime',
            ],
        ]) ?>

    </div>

</div>