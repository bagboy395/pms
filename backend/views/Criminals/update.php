<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Criminals $model */

// 1. Set a descriptive, human-readable page title displaying the criminal's full name
$fullName = $model->first_name . ' ' . $model->last_name;
$this->title = 'Update Profile: ' . $fullName;

// 2. Build out the navigation breadcrumb hierarchy
// This generates trail links: Home > Criminals > [Criminal Name] > Update
$this->params['breadcrumbs'][] = ['label' => 'Criminals', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $fullName, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>

<!-- 
  We wrap the view in our standard container-fluid with top/bottom padding 
  to maintain identical spacing across all registry workspace screens.
-->
<div class="criminals-update container-fluid py-4">

    <!-- Header Block: Aligns Title and metadata descriptions cleanly -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <!-- Header title styled to stand out elegantly -->
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">
                Modifying National ID Document: 
                <!-- Display the suspect's National ID or document primary key inside a clean reference pill badge -->
                <span class="badge bg-secondary text-white rounded px-2 py-1 small fs-7">
                    <?= Html::encode($model->id_number ?: 'No ID Logged') ?>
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