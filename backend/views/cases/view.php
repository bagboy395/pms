<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Cases $model */

// 1. Establish the view tab title to display the case number and title
$this->title = $model->case_number . ': ' . $model->title;

// 2. Set up clean system breadcrumbs
$this->params['breadcrumbs'][] = ['label' => 'Cases', 'url' => ['index']];
$this->params['breadcrumbs'][] = $model->title;

// Loads the standard asset packages for JS action items like confirmation dialog boxes
\yii\web\YiiAsset::register($this);
?>
<div class="cases-view container-fluid py-4">

    <!-- Header Block: Uses Flexbox to space Case Title away from the Action Buttons -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <!-- Displaying the Case Number & Case Title in a strong bold format -->
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">Comprehensive investigation logs, priority configurations, and incident files.</p>
        </div>
        
        <!-- Action items -->
        <div class="d-flex gap-2 mt-3 mt-md-0">
            <?= Html::a('Update Case File', ['update', 'id' => $model->id], ['class' => 'btn btn-primary px-4']) ?>
            
            <?= Html::a('Delete Case File', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger px-4',
                'data' => [
                    'confirm' => 'Are you absolutely sure you want to permanently delete this case file? All linked record connections will be impacted.',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <!-- Main DetailView Card Wrapper -->
    <div class="card border-0 shadow-sm p-4 mb-4">
        
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-hover detail-view align-middle mb-0'],
            'attributes' => [
                'case_number',
                'title',
                
                // 3. Concatenate the Officer first/last name with proper spacing and bold styles
                [
                    'attribute' => 'officer_id',
                    'label' => 'Assigned Officer',
                    'format' => 'raw',
                    'value' => function ($model) {
                        return $model->officer 
                            ? '<span class="text-dark fw-semibold">' . Html::encode($model->officer->first_name . ' ' . $model->officer->last_name) . '</span>'
                            : '<span class="text-muted italic">No Lead Officer Assigned</span>';
                    }
                ],
                'description:ntext',
                
                // 4. Stylize Status using raw color badge output
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => function ($model) {
                        switch (strtolower($model->status)) {
                            case 'open':
                                return '<span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1">Open</span>';
                            case 'closed':
                                return '<span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1">Closed</span>';
                            case 'pending':
                                return '<span class="badge bg-warning-subtle text-warning rounded-pill px-2.5 py-1">Pending</span>';
                            default:
                                return '<span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1">' . Html::encode($model->status) . '</span>';
                        }
                    }
                ],

                // 5. Stylize Priority level colors (Red alert for High, Yellow for Medium, Gray for Low)
                [
                    'attribute' => 'priority',
                    'format' => 'raw',
                    'value' => function ($model) {
                        switch (strtolower($model->priority)) {
                            case 'high':
                                return '<span class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-1">⚠️ High Priority</span>';
                            case 'medium':
                                return '<span class="badge bg-warning-subtle text-warning rounded-pill px-2.5 py-1">Medium Priority</span>';
                            case 'low':
                                return '<span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1">Low Priority</span>';
                            default:
                                return '<span class="badge bg-dark-subtle text-dark rounded-pill px-2.5 py-1">' . Html::encode($model->priority) . '</span>';
                        }
                    }
                ],
                // ---NEW CRIMINAL RELATION ROW HERE ---
       [
    'attribute' => 'criminal_id',
    'label' => 'Associated Suspect',
    'format' => 'raw',
    'value' => function ($model) {
        // Safe check using the exact relation name: criminal
        if ($model->hasMethod('getCriminal') && $model->criminal) {
            $label = Html::encode($model->criminal->first_name . ' ' . $model->criminal->last_name) . 
                     ' <span class="badge bg-light text-secondary border">(' . Html::encode($model->criminal->id_number ?: 'No ID') . ')</span>';
            
            return Html::a($label, ['/criminals/view', 'id' => $model->criminal_id], [
                'class' => 'text-danger fw-semibold text-decoration-none',
                'title' => 'Click to open complete criminal dossier'
            ]);
        }
        return '<span class="text-muted italic">No suspect currently linked to this case file</span>';
    }
],
                'date_opened:date', // Formatted using built-in localized date formatters
                'date_closed:date',
            ],
        ]) ?>

    </div>

    <!-- Related Database Records: Linked Incidents Panel -->
    <div class="card border-0 shadow-sm p-4 mb-4">
        
        <!-- Header row of the child table card -->
        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
            <div>
                <h4 class="mb-0 text-secondary fw-semibold fs-5">Linked Incidents Log</h4>
                <p class="text-muted small mb-0">Occurrences logged and associated directly under this case file.</p>
            </div>
            <!-- Dynamic routing link that prepopulates the current case_id in the new incident form fields -->
            <?= Html::a('<i class="bi bi-plus-circle me-1"></i> Report Incident', ['/incidents/create', 'case_id' => $model->id], ['class' => 'btn btn-primary btn-sm px-3']) ?>
        </div>

        <!-- Conditional check: If no relation row records are found in the join query -->
        <?php if (empty($model->incidents)): ?>
            <div class="text-center py-4">
                <p class="text-muted mb-0 italic">No incidents linked to this case file.</p>
            </div>
        <?php else: ?>
            <!-- Flush list group removes side margins so it matches our clean card edges -->
            <div class="list-group list-group-flush">
                <?php foreach($model->incidents as $incident): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                        <div>
                            <!-- Bold text title highlighting the type of incident reported -->
                            <span class="fw-bold text-dark fs-6 d-block mb-1"><?= Html::encode($incident->type) ?></span>
                            <!-- Context location information -->
                            <small class="text-secondary d-flex align-items-center">
                                <i class="bi bi-geo-alt-fill text-muted me-1"></i>
                                Location: <?= Html::encode($incident->location) ?>
                            </small>
                        </div>
                        <!-- Displays the date inside a subtle grey border tag -->
                        <span class="badge bg-light text-secondary border px-2.5 py-1.5 fw-semibold small">
                            <?= Yii::$app->formatter->asDate($incident->incident_date) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div>