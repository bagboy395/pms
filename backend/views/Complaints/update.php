<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Complaints $model */

// 1. Set a descriptive, human-readable page title displaying the complainant's name
$complainantName = $model->full_name ?: 'Anonymous Complainant';
$this->title = 'Update Complaint: ' . $complainantName;

// 2. Build out the navigation breadcrumb hierarchy
// This generates trail links: Home > Complaints > Complaint Record > Update
$this->params['breadcrumbs'][] = ['label' => 'Complaints Registry', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $complainantName, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>

<!-- 
  We wrap the view in our standard container-fluid with top/bottom padding 
  to maintain identical spacing across all dashboard workspace screens.
-->
<div class="complaints-update container-fluid py-4">

    <!-- Header Block: Aligns Title and metadata descriptions cleanly -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <!-- Header title styled to stand out elegantly -->
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">
                Modifying Complaint Registry Record: 
                <!-- Display the internal database entry primary key inside a clean reference pill badge -->
                <span class="badge bg-secondary text-white rounded px-2 py-1 small fs-7">
                    Complaint ID #<?= Html::encode($model->id) ?>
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