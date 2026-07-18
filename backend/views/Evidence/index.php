<?php

use common\models\Evidence;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\EvidenceSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Evidences';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="evidence-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Evidence', ['create'], ['class' => 'btn btn-primary']) ?>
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
                    'label' => 'Linked Case',
                    'value' => function ($model) {
                        return $model->case ? $model->case->case_number . ' - ' . $model->case->title : 'Unassigned';
                    },
                ],
                'type',
                'description:ntext',
                'storage_location',
                'date_collected:date',
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => function ($model) {
                        switch (strtolower($model->status)) {
                            case 'stored':
                            case 'secured':
                                return '<span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1">Stored</span>';
                            case 'in lab':
                            case 'analyzing':
                                return '<span class="badge bg-warning-subtle text-warning rounded-pill px-2.5 py-1">In Lab</span>';
                            case 'destroyed':
                            case 'lost':
                                return '<span class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-1">Disposed</span>';
                            default:
                                return '<span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1">' . Html::encode($model->status ?: 'Unknown') . '</span>';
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