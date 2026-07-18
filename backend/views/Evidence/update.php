<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Evidence $model */

// 1. Set a descriptive, human-readable page title displaying the evidence type
$evidenceType = $model->type ?: 'Logged Item';
$this->title = 'Update Evidence: ' . $evidenceType;

// 2. Build out the navigation breadcrumb hierarchy
// This generates trail links: Home > Evidence > [Evidence Type] > Update
$this->params['breadcrumbs'][] = ['label' => 'Evidence Registry', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $evidenceType, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>

<!-- 
  We wrap the view in our standard container-fluid with top/bottom padding 
  to maintain identical spacing across all police management workspace screens.
-->
<div class="evidence-update container-fluid py-4">

    <!-- Header Block: Aligns Title and metadata descriptions cleanly -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <!-- Header title styled to stand out elegantly -->
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">
                Modifying Evidence Record: 
                <!-- Display the internal database entry primary key inside a clean reference pill badge -->
                <span class="badge bg-secondary text-white rounded px-2 py-1 small fs-7">
                    Record ID #<?= Html::encode($model->id) ?>
                </span>
                <?php if ($model->storage_location): ?>
                    <!-- Show storage location context if available -->
                    <span class="ms-1 text-secondary">
                        stored in <strong><?= Html::encode($model->storage_location) ?></strong>
                    </span>
                <?php endif; ?>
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