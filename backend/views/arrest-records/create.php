<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\ArrestRecords $model */

$this->title = 'Create Arrest Records';
$this->params['breadcrumbs'][] = ['label' => 'Arrest Records', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="arrest-records-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
