<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Incidents $model */

// 1. Set a descriptive, human-readable page title displaying the incident classification type
$this->title = 'Update Incident: ' . ($model->type ?: 'Log Entry');

// 2. Build out the navigation breadcrumb hierarchy
// This generates trail links: Home > Incidents > [Incident ID] > Update
$this->params['breadcrumbs'][] = ['label' => 'Incidents', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'Incident ID: ' . $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>

<!-- 
  We wrap the view in our standard container-fluid with top/bottom padding 
  to maintain identical spacing across all police management workspace screens.
-->
<div class="incidents-update container-fluid py-4">

    <!-- Header Block: Aligns Title and metadata descriptions cleanly -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <!-- Header title styled to stand out elegantly -->
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">
                Modifying Registry Record ID: 
                <!-- Display the database entry primary key inside a clean reference pill badge -->
                <span class="badge bg-secondary text-white rounded px-2 py-1 small fs-7">
                    #<?= Html::encode($model->id) ?>
                </span>
            </p>
        </div>
    </div>

    <!-- 
      Rendering our beautifully redesigned grid-based _form.php view.
      Yii2 automatically loads the existing database records into the form fields!
    -->
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>