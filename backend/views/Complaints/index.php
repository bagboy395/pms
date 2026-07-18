<?php

use common\models\Complaints;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\ComplaintsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Complaints';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="complaints-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Complaints', ['create'], ['class' => 'btn btn-primary']) ?>
    </p>

    <div class="card border-0 shadow-sm p-4">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-hover align-middle'],
            'headerRowOptions' => ['class' => 'table-light text-secondary small text-uppercase fw-semibold'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                'full_name',
                'contact',
                'type',
                'location',
                'incident_date:date',
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => function ($model) {
                        switch (strtolower($model->status)) {
                            case 'resolved':
                            case 'closed':
                                return '<span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1">Resolved</span>';
                            case 'under investigation':
                            case 'investigating':
                                return '<span class="badge bg-warning-subtle text-warning rounded-pill px-2.5 py-1">Investigating</span>';
                            default:
                                return '<span class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-1">Pending</span>';
                        }
                    },
                ],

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