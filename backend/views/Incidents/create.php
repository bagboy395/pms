<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Incidents $model */

// 1. Set a clean page title for the browser tab and page header
$this->title = 'Report New Incident';

// 2. Configure breadcrumb paths for clean structural navigation
// Paths generated: Home > Incidents > Report New Incident
$this->params['breadcrumbs'][] = ['label' => 'Incidents', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- 
  We wrap the layout inside 'container-fluid py-4' to ensure consistent 
  horizontal margins and top vertical padding across all our app views.
-->
<div class="incidents-create container-fluid py-4">

    <!-- Header Block: Aligns Title and Description cleanly -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <!-- Using utility classes to make the heading stand out -->
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">Log an occurrence, link it to an active case file, and assign the reporting officer.</p>
        </div>
    </div>

    <!-- 
      Rendering our beautifully redesigned grid-based _form.php view.
      Yii2 passes the current active Incidents model instance ($model) directly into the form.
    -->
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>