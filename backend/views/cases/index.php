<?php

use common\models\Cases;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\CasesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Cases';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cases-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Cases', ['create'], ['class' => 'btn btn-primary']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>


    <div class="card border-0 shadow-sm p-4">
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => ['class' => 'table table-hover table-striped align-middle'], // Added Bootstrap classes
    'summaryOptions' => ['class' => 'text-muted mb-3'], // Styling the summary text
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            ['attribute' => 'officer_id',
             'label' => 'Assigned Officer',
             'value' => 'officer.first_name', // pulling name from officer table 
            ],
            'case_number',
            'title',
            'description:ntext',
            //'priority',
            'date_opened:date',
            //'date_closed',
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => function ($model){
                    switch(strtolower($model->status)) {
                        case 'closed':
                            return '<span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1">Closed</span>';
                        case 'pending' :    
                            return '<span class="badge bg-warning-subtle text-warning rounded-pill px-2.5 py-1">Pending</span>';
                        case 'Open' :    
                            return '<span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1">Pending</span>';
                    }
                }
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
