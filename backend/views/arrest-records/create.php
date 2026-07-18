<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\ArrestRecords $model */

// 1. Establish a clear, professional page title
$this->title = 'Log New Arrest Record';

// 2. Configure breadcrumb paths for clean structural navigation
// Paths generated: Home > Arrest Records > Log New Arrest Record
$this->params['breadcrumbs'][] = ['label' => 'Arrest Records', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- 
  We wrap the layout inside 'container-fluid py-4' to ensure consistent 
  horizontal margins and top vertical padding across all our app views.
-->
<div class="arrest-records-create container-fluid py-4">

    <!-- Header Block: Aligns Title and Description cleanly -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <!-- Using utility classes to make the heading stand out -->
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">Create a new booking entry, document official penal charges, set the arrest location, and link the record to an active case file.</p>
        </div>
    </div>

    <!-- 
      Rendering our beautifully redesigned grid-based _form.php view.
      Yii2 passes the current active ArrestRecords model instance ($model) directly into the form.
    -->
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>