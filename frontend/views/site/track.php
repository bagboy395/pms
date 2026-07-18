<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var common\models\Complaints|null $complaint */
/** @var common\models\Complaints[] $recentComplaints */

$this->title = 'Track Complaint Status';
?>

<div class="container py-5">
    
    <!-- Header Block -->
    <div class="mb-5 text-center">
        <h1 class="display-6 fw-bold text-gray-800 mb-2">🔎 Public Tracking Registry</h1>
        <p class="text-muted col-lg-6 mx-auto">Check the progress of your submitted report or monitor public logs across the department.</p>
    </div>

    <div class="row g-4">
        
        <!-- Left Side: Search Form & Single Record View (8/12 grid spaces) -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 rounded-4 mb-4">
                <h5 class="fw-bold text-dark mb-4">Search by Reference ID</h5>
                
                <!-- 
                  Sleek search input layout:
                  - We target the root frontend web index.
                  - We inject the hidden route parameter 'r' so Yii2 knows which controller action to hit.
                -->
                <form method="get" action="<?= Url::to(['/site/track']) ?>">
                    <!-- This hidden field ensures Yii2 routes the request to SiteController::actionTrack() -->
                    <input type="hidden" name="r" value="site/track">
                    
                    <div class="row g-2">
                        <div class="col-md-9">
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0 text-muted">#</span>
                                <input type="number" name="id" class="form-control form-control-lg bg-light border-start-0 fs-6" 
                                       placeholder="e.g. 1024, 1025..." 
                                       value="<?= Html::encode(Yii::$app->request->get('id')) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary btn-lg w-100 fs-6 fw-semibold">Search File</button>
                        </div>
                    </div>
                </form>
            </div>
                

            <!-- Lookup Results Rendering Block -->
            <?php if ($complaint): ?>
                <div class="card border-0 shadow-sm rounded-4 border-start border-primary border-4 p-4 animate-fade-in">
                    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                        <div>
                            <span class="text-primary fw-semibold small">Complaint Ticket Details</span>
                            <h3 class="fw-bold text-dark mb-0">Record #<?= Html::encode($complaint->id) ?></h3>
                        </div>
                        
                        <!-- Fixed Status Badge Logic (using subtle clean badges) -->
                        <div>
                            <?php 
                            $status = strtolower($complaint->status);
                            if ($status === 'resolved'): ?>
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1.5 fs-7">✓ Resolved</span>
                            <?php elseif ($status === 'reviewed'): ?>
                                <span class="badge bg-info-subtle text-info rounded-pill px-3 py-1.5 fs-7">🔍 Under Review</span>
                            <?php else: ?>
                                <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-1.5 fs-7">⏳ Pending Registry</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Dossier parameters -->
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <p class="mb-1 text-muted small">Filed By</p>
                            <p class="fw-semibold text-dark"><?= Html::encode($complaint->full_name ?: 'Anonymous') ?></p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-1 text-muted small">Complaint Category</p>
                            <p class="fw-semibold text-dark"><span class="badge bg-light text-secondary border"><?= Html::encode($complaint->type) ?></span></p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-1 text-muted small">Occurrence Location</p>
                            <p class="fw-semibold text-dark">📍 <?= Html::encode($complaint->location) ?></p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-1 text-muted small">Submitted Timestamp</p>
                            <p class="fw-semibold text-dark">📅 <?= Yii::$app->formatter->asDate($complaint->created_at) ?></p>
                        </div>
                        <div class="col-12 mt-4">
                            <p class="mb-1 text-muted small">Complainant Narrative Description</p>
                            <div class="bg-light p-3 rounded-3 text-secondary small" style="white-space: pre-line;">
                                <?= Html::encode($complaint->description) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php elseif (Yii::$app->request->get('id')): ?>
                <div class="alert alert-danger border-0 rounded-4 shadow-sm p-4 d-flex align-items-center gap-3">
                    <span class="fs-3">🚫</span>
                    <div>
                        <strong class="d-block">No File Found</strong>
                        <span class="small opacity-75">We couldn't locate a complaint registered with ID #<?= Html::encode(Yii::$app->request->get('id')) ?>. Please check your reference card and try again.</span>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right Side: Recent Submissions / Global History (4/12 grid spaces) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 rounded-4 bg-light">
                <h5 class="fw-bold text-dark mb-3">📋 Recent Public Activity</h5>
                <p class="text-muted small mb-4">Latest complaints filed across the sector. Identifiable records are masked for privacy.</p>
                
                <div class="d-flex flex-column gap-3">
                    <?php
                    // Fetch the 4 most recent public complaints in the system
                    $recentLogs = \common\models\Complaints::find()
                        ->orderBy(['created_at' => SORT_DESC])
                        ->limit(4)
                        ->all();

                    if (!empty($recentLogs)):
                        foreach ($recentLogs as $log): 
                            $logStatus = strtolower($log->status);
                    ?>
                        <div class="bg-white p-3 rounded-3 shadow-xs border-start border-3 border-secondary">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="fw-bold small text-dark">Ticket #<?= $log->id ?></span>
                                
                                <!-- Compact Status pills -->
                                <?php if ($logStatus === 'resolved'): ?>
                                    <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 fs-8">Closed</span>
                                <?php elseif ($logStatus === 'reviewed'): ?>
                                    <span class="badge bg-info-subtle text-info rounded-pill px-2 py-1 fs-8">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-warning-subtle text-warning rounded-pill px-2 py-1 fs-8">Pending</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="text-secondary small" style="font-size: 0.85rem;">
                                <div><strong>Category:</strong> <?= Html::encode($log->type) ?></div>
                                <div><strong>Area:</strong> 📍 <?= Html::encode($log->location) ?></div>
                            </div>
                        </div>
                    <?php 
                        endforeach; 
                    else: 
                    ?>
                        <p class="text-muted text-center small italic my-4">No recent submissions registered.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>

</div>