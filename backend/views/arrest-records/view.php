<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\ArrestRecords $model */

// 1. Set a clean, human-readable title displaying the suspect's name
$suspectName = $model->criminal 
    ? $model->criminal->first_name . ' ' . $model->criminal->last_name 
    : 'Unknown Suspect';

$this->title = 'Booking Sheet: ' . $suspectName;

// 2. Set up breadcrumb navigation paths
$this->params['breadcrumbs'][] = ['label' => 'Arrest Records', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Booking Details';

// Register standard Yii2 assets for jquery event bindings (like confirm popups)
\yii\web\YiiAsset::register($this);
?>
<div class="arrest-records-view container-fluid py-4">

    <!-- Header Block: Aligns Booking sheet details and control action items side-by-side -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">
                Logged under Official Booking Entry: 
                <!-- Display the primary key inside a neat reference badge -->
                <span class="badge bg-secondary text-white rounded px-2.5 py-1 small fs-7">
                    Record ID #<?= Html::encode($model->id) ?>
                </span>
            </p>
        </div>
        
        <!-- Booking Record Controls -->
        <div class="d-flex gap-2 mt-3 mt-md-0">
            <?= Html::a('Edit Booking Details', ['update', 'id' => $model->id], ['class' => 'btn btn-primary px-4']) ?>
            
            <?= Html::a('Delete Record', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger px-4',
                'data' => [
                    'confirm' => 'Are you absolutely sure you want to permanently delete this arrest record? This action cannot be undone and will affect related crime metrics.',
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
                
                // 3. Dynamic Suspect Link: Show full name and ID with a direct dynamic link to their dossier
                [
                    'attribute' => 'criminal_id',
                    'label' => 'Suspect / Criminal Profile',
                    'format' => 'raw',
                    'value' => function ($model) {
                        if ($model->criminal) {
                            $label = Html::encode($model->criminal->first_name . ' ' . $model->criminal->last_name) . 
                                     ' <span class="badge bg-light text-secondary border">(' . Html::encode($model->criminal->id_number ?: 'No ID') . ')</span>';
                            // Generates a clickable redirect anchor pointing directly to our Criminal view page
                            return Html::a($label, ['/criminals/view', 'id' => $model->criminal_id], [
                                'class' => 'text-primary fw-semibold text-decoration-none',
                                'title' => 'Click to view complete suspect dossier'
                            ]);
                        }
                        return '<span class="text-muted italic">Profile Removed or Missing</span>';
                    }
                ],

                // 4. Dynamic Arresting Officer Relationship: Fetch Full Name + Badge (using Yii's generated camelCase relation)
                [
                    'attribute' => 'officer_id',
                    'label' => 'Arresting Officer',
                    'format' => 'raw',
                    'value' => function ($model) {
                        return $model->officer 
                            ? '<span class="text-dark fw-semibold">' . Html::encode($model->officer->first_name . ' ' . $model->officer->last_name) . ' </span><span class="badge bg-light text-secondary border">(' . Html::encode($model->officer->badge_number) . ')</span>'
                            : '<span class="text-muted italic">No Officer Assigned</span>';
                    }
                ],

                // 5. Dynamic Case Relationship: Show Case Number and Title instead of raw case_id number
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
                
                // Render paragraphs beautifully
                'charges:ntext',
                
                // Format the database date string into clean localized format
                'arrest_date:date',
                
                'location',
                
                'notes:ntext',
            ],
        ]) ?>

    </div>

</div>