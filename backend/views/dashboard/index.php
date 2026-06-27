<?php
use yii\helpers\Html;
?>

<?php
/** @var yii\web\View $this */
?>

<h1>Admin Dashboard</h1> <br>
<p class="lead">Welcome back,
  <b><?= Yii::$app->user->identity->name?></b>
</p> 
<div class="row">
    <div class="col-md-4 col-sm-12">
      <div class="card bg-primary text-white">
        <div class="card-body">
            <h5>Officers</h5>
            <h2><?=$Officers?></h2>
        </div>
      </div>  
    </div>
       <div class="col-md-4 col-sm-12">
      <div class="card bg-warning text-white">
        <div class="card-body">
           <h5>Cases</h5>
            <h2><?=$Cases?></h2>
        </div>
      </div>  
    </div>
       <div class="col-md-4 col-sm-12">
      <div class="card bg-danger text-white">
        <div class="card-body">
           <h5>Incidents</h5>
            <h2><?=$Incidents?></h2>
        </div>
      </div>  
    </div>
       <div class="col-md-4 col-sm-12">
      <div class="card text-white" style="background-color:#6f42c1;">
        <div class="card-body">
           <h5>Criminals</h5>
            <h2><?=$Criminals?></h2>
        </div>
      </div>  
    </div>
       <div class="col-md-4 col-sm-12">
      <div class="card bg-dark text-white">
        <div class="card-body">
            <h5>Arrests</h5>
            <h2><?=$ArrestRecords?></h2>
        </div>
      </div>  
    </div>
</div>

<br><br>
<?php //chart.js bar chart
$this->title= 'Reports & Analytics';?>

<h1>Reports & Analytics</h1> <?= Html::a('Export to CSV',['export-csv'],['class'=>'btn btn-success']);?> <br><br>

<?php $form = \yii\widgets\ActiveForm::begin([
  'method'=> 'get',
  'action'=> ['dashboard/index'],
]); ?>
  <div class="row mb-3">
    <div class="col-md-4">
      <label>From Date</label>
      <input type="date" name="start_date" class="form-control" value="<?=Yii::$app->request->get('start_date')?>">
    </div>
    <div class="col-md-4">
      <label>To date</label>
      <input type="date" name="end_date" class="form-control" value="<? Yii::$app->request->get('end_date')?>">
    </div>
    <div class="col-md-4 d-flex align-items-end">
      <button type="submit" class="btn btn-primary">Filter</button>
    </div>
  </div>
<?php \yii\widgets\ActiveForm::end();?>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h5>System Overview</h5>
                <canvas id="myChart"></canvas>
            </div>
        </div>
    </div>
</div>


<?php $this->registerJsFile('/PMS/pms-system/backend/web/js/chart.js',['position'=>yii\web\view::POS_HEAD]);?>
<script> //using javascript to assing various labels and counts
    const ctx = document.getElementById('myChart')
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Officers', 'Cases', 'Incidents', 'Criminals', 'Arrests'],
            datasets: [{
              label: 'Total Records',
              data: [<?=$Officers?>,<?= $Cases?>,<?= $Incidents ?>,<?= $Criminals ?>,<?= $ArrestRecords ?>],
              backgroundColor:[
                '#0d6efd',
                '#ffc107',
                '#dc3545',
                '#6f42c1',
                '#212529',
              ],
            }]
        }
    });
</script>

















 
             
             
            