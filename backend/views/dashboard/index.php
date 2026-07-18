<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
$this->title = 'Admin Dashboard';

// Add FontAwesome for the premium icons
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
?>

<style>
    .stat-card { transition: transform 0.2s; border: none; border-radius: 15px; }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
    .icon-box { width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 12px; }
    .chart-container { background: #fff; padding: 20px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
</style>

<!-- Welcome Section -->
<div class="mb-4">
    <h2 class="fw-bold">Admin Dashboard</h2>
    <p class="text-muted">Welcome back, <b><?= Yii::$app->user->identity->name ?></b></p>
</div>

<!-- Stat Cards -->
<div class="row g-4 mb-5">
    <?php 
    $stats = [
        ['title' => 'Officers', 'value' => $Officers, 'icon' => 'fa-user-shield', 'color' => 'primary'],
        ['title' => 'Cases', 'value' => $Cases, 'icon' => 'fa-file-alt', 'color' => 'info'],
        ['title' => 'Incidents', 'value' => $Incidents, 'icon' => 'fa-exclamation-triangle', 'color' => 'warning'],
        ['title' => 'Criminals', 'value' => $Criminals, 'icon' => 'fa-user-ninja', 'color' => 'danger'],
        ['title' => 'Arrests', 'value' => $ArrestRecords, 'icon' => 'fa-handcuffs', 'color' => 'dark'],
    ];
    
    foreach ($stats as $stat): ?>
        <div class="col-md-2 col-sm-6">
            <div class="card stat-card shadow-sm h-100 p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="icon-box bg-<?= $stat['color'] ?> bg-opacity-10 text-<?= $stat['color'] ?>">
                        <i class="fas <?= $stat['icon'] ?>"></i>
                    </div>
                    <small class="text-success fw-bold"><i class="fas fa-arrow-up"></i> 2%</small>
                </div>
                <h6 class="text-muted text-uppercase small mb-1"><?= $stat['title'] ?></h6>
                <h3 class="fw-bold m-0"><?= $stat['value'] ?></h3>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Reports & Analytics Section -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Reports & Analytics</h4>
    <?= Html::a('<i class="fas fa-file-csv me-1"></i> Export to CSV', ['export-csv'], ['class' => 'btn btn-primary shadow-sm']) ?>
</div>

<?php $form = ActiveForm::begin(['method' => 'get', 'action' => ['dashboard/index']]); ?>
<div class="row align-items-end mb-4">
    <div class="col-md-3">
        <label class="small text-muted mb-1">From Date</label>
        <input type="date" name="start_date" class="form-control" value="<?= Yii::$app->request->get('start_date') ?>">
    </div>
    <div class="col-md-3">
        <label class="small text-muted mb-1">To Date</label>
        <input type="date" name="end_date" class="form-control" value="<?= Yii::$app->request->get('end_date') ?>">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-outline-primary w-100">Filter Data</button>
    </div>
</div>
<?php ActiveForm::end(); ?>

<!-- Chart Section -->
<div class="chart-container">
    <h5 class="fw-bold mb-4">System Overview</h5>
    <canvas id="myChart" height="100"></canvas>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('myChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Officers', 'Cases', 'Incidents', 'Criminals', 'Arrests'],
            datasets: [{
                label: 'Total Records',
                data: [<?= $Officers ?>, <?= $Cases ?>, <?= $Incidents ?>, <?= $Criminals ?>, <?= $ArrestRecords ?>],
                backgroundColor: '#2563eb',
                borderRadius: 8,
                barThickness: 50
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { display: false } } }
        }
    });
</script>