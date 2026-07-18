<?php
/** @var \yii\web\View $this */
/** @var string $content */

use backend\assets\AppAsset;
use common\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

// 1. Centralized Links with Icons
// We add HTML <i> tags directly to the label. 
$navItems = [
    ['label' => '<i class="fas fa-tachometer-alt me-2"></i> Dashboard', 'url' => ['/dashboard'], 'active' => Yii::$app->controller->id == 'dashboard'],
    ['label' => '<i class="fas fa-user-shield me-2"></i> Officers', 'url' => ['/officers'], 'active' => Yii::$app->controller->id == 'officers'],
    ['label' => '<i class="fas fa-file-alt me-2"></i> Cases', 'url' => ['/cases'], 'active' => Yii::$app->controller->id == 'cases'],
    ['label' => '<i class="fas fa-exclamation-triangle me-2"></i> Incidents', 'url' => ['/incidents'], 'active' => Yii::$app->controller->id == 'incidents'],
    ['label' => '<i class="fas fa-user-ninja me-2"></i> Criminals', 'url' => ['/criminals'], 'active' => Yii::$app->controller->id == 'criminals'],
    ['label' => '<i class="fas fa-fingerprint me-2"></i> Evidence', 'url' => ['/evidence'], 'active' => Yii::$app->controller->id == 'evidence'],
    ['label' => '<i class="fas fa-handcuffs me-2"></i> Arrest Records', 'url' => ['/arrest-records'], 'active' => Yii::$app->controller->id == 'arrest-records'],
    ['label' => '<i class="fas fa-comments me-2"></i> Complaints', 'url' => ['/complaints'], 'active' => Yii::$app->controller->id == 'complaints'],
];
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <!-- FontAwesome for the premium icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header>
    <?php
    NavBar::begin([
        'brandLabel' => Html::img('@web/Pms blue.png', ['alt' => 'PMS Logo', 'style' => 'height:75px; width:100px']),
        'brandUrl' => Yii::$app->homeUrl,
        'options' => ['class' => 'navbar navbar-expand-md navbar-light bg-white shadow-sm fixed-top'],
    ]);

    // Mobile Menu: Only shows on small screens (d-md-none hides it on desktop)
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav me-auto mb-2 mb-md-0 d-md-none'],
        'items' => $navItems,
        'encodeLabels' => false, // Required to render HTML icons
    ]);

    if (!Yii::$app->user->isGuest) {
        echo Html::beginForm(['/site/logout'], 'post', ['class' => 'd-flex ms-auto'])
            . Html::submitButton('Logout ' . Yii::$app->user->identity->name, ['class' => 'btn btn-outline-danger logout'])
            . Html::endForm();
    }
    NavBar::end();
    ?>
</header>

<main role="main" class="flex-shrink-0" style="padding-top: 80px;">
    <div class="container-fluid px-4">
        <?= Breadcrumbs::widget(['links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : []]) ?>
        <?= Alert::widget() ?>

        <div class="row">
            <!-- Sidebar: Hidden on mobile (d-none), visible on desktop (d-md-block) -->
            <div class="col-md-2 sidebar min-vh-100 p-3 d-none d-md-block bg-light">
                <?= Nav::widget([
                    'options' => ['class' => 'nav-pills flex-column'],
                    'items' => $navItems,
                    'encodeLabels' => false, // Required to render HTML icons
                ]) ?>
            </div>

            <!-- main content -->
            <div class="col-12 col-md-10">
                <?= $content ?>
            </div>
        </div>
    </div>
</main>

<footer class="footer mt-auto py-3 text-muted">
    <div class="container">&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();