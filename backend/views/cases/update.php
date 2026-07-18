<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Cases $model */

// 1. Define a clear, active title that tells the user exactly which case is being modified
$this->title = 'Update Case: ' . $model->title;

// 2. Build the breadcrumb navigation hierarchy
// This generates links: Home > Cases > [Case Title] > Update
$this->params['breadcrumbs'][] = ['label' => 'Cases', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>

<!-- 
  We wrap the update view in 'container-fluid py-4' to ensure consistent 
  horizontal margins and top vertical padding across all our app views.
-->
<div class="cases-update container-fluid py-4">

    <!-- Header Block: Aligns Title and metadata descriptions cleanly -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <!-- Using utility text classes to make the heading pop -->
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">
                Modifying Case File: 
                <!-- Show the unique database Case Number as a clean reference pill -->
                <span class="badge bg-secondary text-white rounded px-2 py-1 small fs-7">
                    <?= Html::encode($model->case_number) ?>
                </span>
            </p>
        </div>
    </div>

    <!-- 
      Rendering our beautifully redesigned grid-based _form.php view.
      Yii2 automatically loads the existing database records into the input fields!
    -->
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>