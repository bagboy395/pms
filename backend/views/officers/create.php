<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Officers $model */

$this->title = 'Create Officer Profile';
$this->params['breadcrumbs'][] = ['label' => 'Officers', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="officers-create container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="text-muted mb-0 small">Register and assign a new law enforcement officer to the system database.</p>
        </div>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>