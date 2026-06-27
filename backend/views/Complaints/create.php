<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Complaints $model */

$this->title = 'Create Complaints';
$this->params['breadcrumbs'][] = ['label' => 'Complaints', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="complaints-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
