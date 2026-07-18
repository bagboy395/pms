<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Officers $model */

// Set the browser tab title to show the officer's full name instead of a cold ID number
$this->title = $model->first_name . ' ' . $model->last_name;

// Registering breadcrumb trail paths for clean UI navigation
$this->params['breadcrumbs'][] = ['label' => 'Officers', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

// Loads the standard Yii2 asset packages for jQuery-dependent event behaviors (like Delete confirmation overlays)
\yii\web\YiiAsset::register($this);
?>
<div class="officers-view container-fluid py-4">

    <!-- Header Block: Aligns Officer Profile Name with Action Buttons using Bootstrap Flexbox -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">Officer Database Profile & Contact Information Card</p>
        </div>
        
        <!-- Profile Action Controls -->
        <div class="d-flex gap-2 mt-3 mt-md-0">
            <!-- Edit Button: Navigates to update action for this record -->
            <?= Html::a('Update Profile', ['update', 'id' => $model->id], ['class' => 'btn btn-primary px-4']) ?>
            
            <!-- Delete Button: Triggers a secure POST request accompanied by an alert box wrapper -->
            <?= Html::a('Delete Profile', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger px-4',
                'data' => [
                    'confirm' => 'Are you absolutely sure you want to delete this officer profile? This action cannot be undone.',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <!-- Wrapped DetailView within our signature shadow-sm corporate card wrapper -->
    <div class="card border-0 shadow-sm p-4">
        
        <?= DetailView::widget([
            'model' => $model,
            // Customizes the raw HTML layout of the rendered table elements (removes heavy borders and adds a hover state)
            'options' => ['class' => 'table table-striped table-hover detail-view align-middle'],
            'attributes' => [
                // Display the Badge Number prominently first
                'badge_number',
                
                // Pull and concatenate the linked User Account credentials instead of raw 'user_id'
                [
                    'attribute' => 'user_id',
                    'label' => 'Associated System Account',
                    'format' => 'raw',
                    'value' => function ($model) {
                        // Safe navigation operator check: Is there an active User object linked?
                        return $model->user 
                            ? '<span class="text-dark fw-semibold">' . Html::encode($model->user->name) . '</span>' 
                            : '<span class="text-muted">No Account Linked</span>';
                    }
                ],

                // Pull the Station Name dynamically instead of raw 'station_id'
                [
                    'attribute' => 'station_id',
                    'label' => 'Assigned Station',
                    'value' => function ($model) {
                        return $model->station ? $model->station->name : 'No Assigned Station';
                    }
                ],

                // Capitalize the Rank to look correct in print layouts
                [
                    'attribute' => 'rank',
                    'value' => function ($model) {
                        return ucfirst($model->rank); // Capitalizes the first letter (e.g., 'sergeant' -> 'Sergeant')
                    }
                ],
                
                'first_name',
                'last_name',
                'phone',

                // Stylize Status string using our color-coded Bootstrap badge logic
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => function ($model) {
                        if (strtolower($model->status) === 'active') {
                            return '<span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1">Active</span>';
                        }
                        return '<span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1">Inactive</span>';
                    }
                ],

                // Format the native date timestamp cleanly using Yii2's localized date formatter helper
                'hire_date:date',
            ],
        ]) ?>

    </div>

</div>