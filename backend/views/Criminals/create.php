<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Criminals $model */

$this->title = 'Create Criminals';
$this->params['breadcrumbs'][] = ['label' => 'Criminals', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="criminals-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
