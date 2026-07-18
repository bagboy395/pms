<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Cases $model */

// 1. Define the dynamic page title
$this->title = 'Create New Case File';

// 2. Build the breadcrumb navigation hierarchy
// This tells Yii2's breadcrumbs widget to generate links: Home > Cases > Create New Case File
$this->params['breadcrumbs'][] = ['label' => 'Cases', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- 
  We wrap the layout inside 'container-fluid' with top/bottom padding ('py-4') 
  so that it aligns with the rest of your system dashboard pages.
-->
<div class="cases-create container-fluid py-4">

    <!-- Header Block: Aligns Title and Description cleanly -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <!-- Using utility classes to make the heading pop without taking up too much vertical space -->
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">Open a new active investigation file, assign an officer, and set severity parameters.</p>
        </div>
    </div>

    <!-- 
      Rendering our beautifully redesigned grid-based _form.php view.
      Yii2 passes the current active Case model instance ($model) directly into the form.
    -->
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>