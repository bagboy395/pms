<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Stations;

/** @var yii\web\View $this */
/** @var backend\models\OfficersSearch $model */
/** @var yii\widgets\ActiveForm $form */

// Fetch the list of stations from the database to populate a dynamic search dropdown
$stationsList = ArrayHelper::map(Stations::find()->all(), 'id', 'name');
?>

<div class="officers-search mb-4">

    <!-- 
      We begin the search form. 
      - 'action' => ['index']: Submitting this form sends the user back to the index action.
      - 'method' => 'get': Search queries are passed through the URL parameters (e.g. ?badge_number=1042) 
        so that search results can be bookmarked or refreshed.
    -->
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => ['class' => 'needs-validation'],
        // 'fieldConfig' allows us to style all search inputs universally
        'fieldConfig' => [
            'template' => "{label}\n{input}", // No error messages needed on search forms, so we omit {error}
            'labelOptions' => ['class' => 'form-label fw-semibold text-secondary small'],
            'inputOptions' => ['class' => 'form-control'],
        ],
    ]); ?>

    <!-- Wrapping the search filters in a styled card to segment it from the data table below -->
    <div class="card bg-light border-0 shadow-sm p-4">
        
        <div class="d-flex align-items-center mb-3">
            <i class="bi bi-search text-primary me-2"></i> <!-- Search icon -->
            <h5 class="mb-0 text-dark fw-bold">Filter Officers</h5>
        </div>

        <!-- Bootstrap Row: Splitting our search inputs horizontally across the page -->
        <div class="row g-3">
            
            <!-- Col 1: Search by First Name (takes up 3/12 columns on medium screens and up) -->
            <div class="col-md-3">
                <?= $form->field($model, 'first_name')->textInput(['placeholder' => 'First Name...']) ?>
            </div>

            <!-- Col 2: Search by Last Name -->
            <div class="col-md-3">
                <?= $form->field($model, 'last_name')->textInput(['placeholder' => 'Last Name...']) ?>
            </div>

            <!-- Col 3: Search by Badge Number -->
            <div class="col-md-3">
                <?= $form->field($model, 'badge_number')->textInput(['placeholder' => 'Badge No...']) ?>
            </div>

            <!-- Col 4: Filter by Rank (Dropdown selection instead of raw text input) -->
            <div class="col-md-3">
                <?= $form->field($model, 'rank')->dropDownList([
                    'constable' => 'Constable',
                    'sergeant' => 'Sergeant',
                    'inspector' => 'Inspector',
                    'superintendent' => 'Superintendent',
                ], [
                    'prompt' => 'All Ranks',
                    'class' => 'form-select' // Applies Bootstrap styling specifically for dropdown select elements
                ]) ?>
            </div>

            <!-- Col 5: Filter by Assigned Station (Using our database mapped array) -->
            <div class="col-md-4">
                <?= $form->field($model, 'station_id')->dropDownList($stationsList, [
                    'prompt' => 'All Stations',
                    'class' => 'form-select'
                ])->label('Assigned Station') ?> <!-- Custom label instead of default 'Station ID' -->
            </div>

            <!-- Col 6: Filter by Status -->
            <div class="col-md-4">
                <?= $form->field($model, 'status')->dropDownList([
                    'active' => 'Active',
                    'inactive' => 'Inactive',
                ], [
                    'prompt' => 'All Statuses',
                    'class' => 'form-select'
                ]) ?>
            </div>

            <!-- Col 7: Action Buttons (Submit & Reset) -->
            <div class="col-md-4 d-flex align-items-end gap-2">
                <!-- Submit button triggers the 'get' action with filter parameters -->
                <?= Html::submitButton('Search', ['class' => 'btn btn-primary w-100 py-2']) ?>
                
                <!-- Reset button clears out all URL search parameters and shows all records -->
                <?= Html::a('Reset', ['index'], ['class' => 'btn btn-outline-secondary w-100 py-2']) ?>
            </div>

        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>