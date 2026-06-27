<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Cases $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Cases', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="cases-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'officer_id',
            'case_number',
            'title',
            'description:ntext',
            'status',
            'priority',
            'date_opened',
            'date_closed',
        ],
    ]) ?>

</div>

<h4>Linked Incidents</h4>
<?php foreach($model -> incidents as $incident): ?>
    <p><?=$incident->type?>-<?=$incident->incident_date?></p>
    <?php endforeach;?>

    <?= Html::a('Report Incident',
    ['/incidents/create', 'case_id'=>$model->id],
    ['class'=> 'btn btn-primary'])?>

    <h4>Linked Evidence</h4>
    <?php foreach($model->evidences as $evidence):?>
        <p><?=$evidence->type?> - <?=$evidence -> description ?></p>
        <?php endforeach;?>