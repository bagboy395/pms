<?php

use common\models\ArrestRecords;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\ArrestRecordsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Arrest Records';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="arrest-records-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Arrest Records', ['create'], ['class' => 'btn btn-primary']) ?>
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
                    'attribute' => 'criminal_id',
                    'label' => 'Arrested Person',
                    'value' => function ($model) {
                        return $model->criminal ? $model->criminal->first_name . ' ' . $model->criminal->last_name : 'Unknown';
                    },
                ],
                [
                    'attribute' => 'officer_id',
                    'label' => 'Arresting Officer',
                    'value' => function ($model) {
                        return $model->officer ? $model->officer->first_name . ' ' . $model->officer->last_name : 'Unknown';
                    },
                ],
                [
                    'attribute' => 'case_id',
                    'label' => 'Linked Case',
                    'value' => function ($model) {
                        return $model->case ? $model->case->case_number : 'No Linked Case';
                    },
                ],
                'charges:ntext',
                'arrest_date:date',
                'location',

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