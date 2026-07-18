<?php

use common\models\Officers;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\OfficersSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Officers';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="officers-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Officers', ['create'], ['class' => 'btn btn-primary']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <div class="card border-0 shadow-sm p-4">
     
    <?= \yii\grid\GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'tableOptions' => ['class' => 'table table-hover table-striped align-middle'], // Added Bootstrap classes
    'summaryOptions' => ['class' => 'text-muted mb-3'], // Styling the summary text
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],
        'badge_number',
         [
                'attribute' => 'user_id',
                'label' => 'Officer Name',
                'value' => 'user.name', //pulls the 'name' field from the linked user table 
            ],
        [
                'attribute' => 'station_id',
                'label' => 'Assigned Station',
                'value' => 'station.name',  //pulls the 'name' field from the linked station table
            ],
        'rank',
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
