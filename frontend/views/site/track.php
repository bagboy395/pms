<?php
use yii\helpers\Html;


$this->title= 'Track Complaint';
?>
<div class="container mt-5">
    <h2>Track Your Complaint</h2>
    <form method="get" action="/PMS/pms-system/frontend/web/index.php">
     <input type="hidden" name="r" value="site/track">
        <div class="row mb-4">
            <div class="col-md-6">
                <label>Enter Complaint ID</label>
                <Input type="number" name="id" class="form-control" placeholder="Enter your complaint ID" 
                value="<?= Yii::$app->request->get('id')?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </div>
    </form>

    <?php if ($complaint): ?>
        <div class="card">
            <div class="card-body"> 
                <h4>Complaint #<?=$complaint->id?></h4>
                <p><b>Name:</b><?=$complaint->full_name?></p>
                <p><b>Type:</b><?=$complaint->type?></p>
                <p><b>Location:</b><?=$complaint->location?></p>
                <p><b>Description:</b><?=$complaint->description?></p>
                <p><b>Status:</b><span class="badge bg-<?=$complaint->status='resolved'?'success':
                ($complaint->status='reviwed'?'warning':'secondary')?>">
                 <?= strtoupper($complaint->status)?>    
            </span></p>
            <p><b>Submitted:</b><?= $complaint->created_at?></p>
            </div>
</div>
<?php elseif (Yii::$app->request->get('id')):?>
    <div class="alert alert-danger">No Complaint found with that ID.</div>
    <?php endif;?>
</div>