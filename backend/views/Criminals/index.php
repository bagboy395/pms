<?php

use common\models\Criminals;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\CriminalsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Criminals';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="criminals-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Criminals', ['create'], ['class' => 'btn btn-primary']) ?>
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
                    'label' => 'Full Name',
                    'value' => function ($model) {
                        return $model->first_name . ' ' . $model->last_name;
                    },
                ],
                'dob:date',
                'gender',
                'id_number',
                'nationality',
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => function ($model) {
                        switch (strtolower($model->status)) {
                            case 'wanted':
                                return '<span class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-1">Wanted</span>';
                            case 'in custody':
                                return '<span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1">In Custody</span>';
                            case 'under investigation':
                                return '<span class="badge bg-warning-subtle text-warning rounded-pill px-2.5 py-1">Under Investigation</span>';
                            default:
                                return '<span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1">' . Html::encode($model->status) . '</span>';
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