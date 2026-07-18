<?php

use common\models\Incidents;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\IncidentsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Incidents';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="incidents-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Incidents', ['create'], ['class' => 'btn btn-primary']) ?>
    </p>

    <div class="card border-0 shadow-sm p-4">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-hover align-middle'],
            'headerRowOptions' => ['class' => 'table-light text-secondary small text-uppercase fw-semibold'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'case_id',
                    'label' => 'Case File',
                    'value' => function ($model) {
                        return $model->case ? $model->case->case_number . ' - ' . $model->case->title : 'Unassigned';
                    },
                ],
                [
                    'attribute' => 'officer_id',
                    'label' => 'Reporting Officer',
                    'value' => function ($model) {
                        return $model->officer ? $model->officer->first_name . ' ' . $model->officer->last_name : 'Unknown';
                    },
                ],
                'type',
                'description:ntext',
                'location',
                'incident_date:date',

               [
            'class' => 'yii\grid\ActionColumn',
            'header' => 'Actions',
            'headerOptions' => ['style' => 'width: 100px;'],
            'template' => '{view} {update} {delete}',
            // This makes the icons look like professional buttons
            'buttons' => [
                'view' => function($url, $model) {
                    return \yii\helpers\Html::a('👁️', $url, ['class' => 'btn btn-sm btn-outline-primary']);
                },
                'update' => function($url, $model) {
                    return \yii\helpers\Html::a('✏️', $url, ['class' => 'btn btn-sm btn-outline-warning mx-1']);
                },
                'delete' => function($url, $model) {
                    return \yii\helpers\Html::a('🗑️', $url, ['class' => 'btn btn-sm btn-outline-danger', 'data-method' => 'post']);
                },
            ],
        ],
            ],
        ]); ?>
    </div>

</div>