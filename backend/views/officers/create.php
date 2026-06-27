<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Officers $model */

$this->title = 'Create Officers';
$this->params['breadcrumbs'][] = ['label' => 'Officers', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="officers-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
