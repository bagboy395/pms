<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Criminals $model */

// 1. Establish a clear, professional page title
$this->title = 'Register Criminal Profile';

// 2. Configure breadcrumb paths for clean structural navigation
// Paths generated: Home > Criminals > Register Criminal Profile
$this->params['breadcrumbs'][] = ['label' => 'Criminals', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- 
  We wrap the layout inside 'container-fluid py-4' to ensure consistent 
  horizontal margins and top vertical padding across all our app views.
-->
<div class="criminals-create container-fluid py-4">

    <!-- Header Block: Aligns Title and Description cleanly -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <!-- Using utility classes to make the heading stand out -->
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">Create a new entry in the criminal registry, verify government identification, and set tracking parameters.</p>
        </div>
    </div>

    <!-- 
      Rendering our beautifully redesigned grid-based _form.php view.
      Yii2 passes the current active Criminals model instance ($model) directly into the form.
    -->
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>