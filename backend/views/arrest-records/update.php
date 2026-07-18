<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\ArrestRecords $model */

// 1. Establish the suspect's full name if the relation exists
$suspectName = $model->criminal 
    ? $model->criminal->first_name . ' ' . $model->criminal->last_name 
    : 'Unknown Suspect';

$this->title = 'Update Booking: ' . $suspectName;

// 2. Build out the navigation breadcrumb hierarchy
// This generates trail links: Home > Arrest Records > Booking Details > Update
$this->params['breadcrumbs'][] = ['label' => 'Arrest Records', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'Booking #' . $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>

<!-- 
  We wrap the view in our standard container-fluid with top/bottom padding 
  to maintain identical spacing across all police management registry screens.
-->
<div class="arrest-records-update container-fluid py-4">

    <!-- Header Block: Aligns Title and metadata descriptions cleanly -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <!-- Header title styled to stand out elegantly -->
            <h1 class="h3 mb-1 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">
                Modifying Booking Registry Entry: 
                <!-- Display the internal database entry primary key inside a clean reference pill badge -->
                <span class="badge bg-secondary text-white rounded px-2 py-1 small fs-7">
                    Booking ID #<?= Html::encode($model->id) ?>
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