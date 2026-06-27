<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\ArrestRecords $model */

$this->title = 'Update Arrest Records: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Arrest Records', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="arrest-records-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
