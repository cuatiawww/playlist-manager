<?php
use yii\helpers\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\bootstrap5\Breadcrumbs;
use app\assets\AppAsset;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> | Admin</title>
    <?php $this->head() ?>
    <!-- Font Awesome (icon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .sidebar { width: 250px; position: fixed; top: 0; left: 0; height: 100%; background: #343a40; color: white; padding-top: 20px; }
        .sidebar a { color: #adb5bd; padding: 10px 20px; display: block; }
        .sidebar a:hover { background: #495057; color: white; }
        .sidebar .nav-header { padding: 10px 20px; font-weight: bold; color: #6c757d; text-transform: uppercase; font-size: 0.8rem; }
        .content-wrapper { margin-left: 250px; padding: 20px; }
        .navbar-admin { background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .main-footer { text-align: center; padding: 15px; background: #f8f9fa; border-top: 1px solid #dee2e6; margin-left: 250px; }
    </style>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="text-center mb-4">
        <h5 class="text-white">Playlist Manager</h5>
    </div>
    <div class="nav-header">Menu</div>
    <?= Nav::widget([
        'options' => ['class' => 'nav flex-column'],
        'items' => [
            ['label' => '<i class="fas fa-home"></i> Dashboard', 'url' => ['/site/index']],
            ['label' => '<i class="fas fa-list"></i> Playlists', 'url' => ['/playlist/index']],
            ['label' => '<i class="fas fa-music"></i> Songs', 'url' => ['/song/index']],
        ],
        'encodeLabels' => false,
    ]) ?>
</aside>

<!-- Content -->
<div class="content-wrapper">
    <!-- Navbar -->
    <nav class="navbar navbar-expand navbar-admin">
        <div class="container-fluid">
            <span class="navbar-text">
                <strong><?= Yii::$app->user->isGuest ? 'Guest' : Yii::$app->user->identity->username ?></strong>
            </span>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <?= Html::a('<i class="fas fa-sign-out-alt"></i> Logout', ['/site/logout'], [
                        'class' => 'nav-link',
                        'data-method' => 'post'
                    ]) ?>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container-fluid mt-3">
        <?= Breadcrumbs::widget([
            'links' => $this->params['breadcrumbs'] ?? [],
        ]) ?>
        <h1 class="h3 mb-3"><?= Html::encode($this->title) ?></h1>
        <?= $content ?>
    </main>

    <!-- Footer
    <footer class="main-footer">
        &copy; My Company <?= date('Y') ?> | Powered by <a href="https://yiiframework.com" target="_blank">Yii2</a>
    </footer> -->
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>