<?php

/** @var yii\web\View $this */

$this->title = 'Police Mangement System';
?>
<div class="container mt-5">
    <div class="text-center mb-5">
        <h1>🚔Police Management System</h1>
        <p class="lead">Report Incidents and track your complaint status</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white text-center p-4">
                <h3>📝 File a Complaint </h3>
                <p>Report an incident or file a complaint</p>
                <?= \yii\helpers\Html::a('File Complaint',['/site/complaint'],['class'=>'btn btn-light mt-2']) ?>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white text-center p-4">
                <h3>🔎 Track Complaint</h3>
                <p>Check the status of your complaint</p>
                <?=\yii\helpers\Html::a('Track Status',['/site/track'],['class'=>'btn btn-light mt-2'])?>
            </div>

        </div>
    </div>