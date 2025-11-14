<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\PlaylistSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Daftar Playlist';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="playlist-index">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i> <?= Html::encode($this->title) ?></h5>
            <?= Html::a('<i class="fas fa-plus"></i> Buat Baru', ['create'], ['class' => 'btn btn-light btn-sm']) ?>
        </div>

        <div class="card-body border-bottom py-3">
            <?php Pjax::begin(['id' => 'pjax-search']) ?>
            <?= Html::beginForm(['index'], 'get', ['class' => 'd-flex gap-2']) ?>
                <?= Html::textInput('PlaylistSearch[title]', $searchModel->title ?? '', [
                    'class' => 'form-control form-control-sm',
                    'placeholder' => 'Cari...',
                    'style' => 'max-width: 180px'
                ]) ?>
                <?= Html::submitButton('<i class="fas fa-search"></i>', ['class' => 'btn btn-primary btn-sm']) ?>
                <?= Html::a('<i class="fas fa-sync"></i>', ['index'], ['class' => 'btn btn-secondary btn-sm', 'data-pjax' => 0]) ?>
            <?= Html::endForm() ?>
            <?php Pjax::end() ?>
        </div>

        <div class="table-responsive">
            <?php Pjax::begin(['id' => 'pjax-grid']) ?>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'layout' => "{items}\n<div class='card-footer bg-light d-flex justify-content-between py-2'>
                    <small class='text-muted'>{summary}</small>
                    <div>{pager}</div>
                </div>",
                'tableOptions' => ['class' => 'table table-sm table-hover align-middle mb-0'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn', 'headerOptions' => ['width' => '40']],

                    [
                        'attribute' => 'title',
                        'format' => 'raw',
                        'value' => fn($m) => Html::a(Html::encode($m->title), ['view', 'id' => $m->id], ['class' => 'text-primary text-decoration-none fw-medium']),
                        'headerOptions' => ['class' => 'text-nowrap'],
                    ],
                    [
                        'attribute' => 'description',
                        'value' => fn($m) => \yii\helpers\StringHelper::truncate(strip_tags($m->description), 40),
                        'contentOptions' => ['class' => 'text-muted small'],
                    ],
                    [
                        'label' => 'Lagu',
                        'value' => fn($m) => '<span class="badge bg-success px-2">' . $m->getSongs()->count() . '</span>',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'text-center'],
                        'headerOptions' => ['width' => '60'],
                    ],
                    [
                        'attribute' => 'created_at',
                        'format' => ['date', 'php:d M'],
                        'contentOptions' => ['class' => 'text-muted small text-center'],
                        'headerOptions' => ['width' => '70'],
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update} {delete}',
                        'buttons' => [
                            'view' => fn($url) => Html::a('<i class="fas fa-eye"></i>', $url, ['class' => 'btn btn-sm btn-outline-primary']),
                            'update' => fn($url) => Html::a('<i class="fas fa-edit"></i>', $url, ['class' => 'btn btn-sm btn-outline-warning']),
                            'delete' => fn($url) => Html::a('<i class="fas fa-trash"></i>', $url, [
                                'class' => 'btn btn-sm btn-outline-danger',
                                'data-confirm' => 'Yakin?', 'data-method' => 'post'
                            ]),
                        ],
                        'contentOptions' => ['class' => 'text-center'],
                        'headerOptions' => ['width' => '85'],
                    ],
                ],
            ]); ?>
            <?php Pjax::end() ?>
        </div>
    </div>
</div>

<style>
.table-sm td, .table-sm th { padding: 0.45rem !important; }
.badge { font-size: 0.7rem; }
.fw-medium { font-weight: 500; }
</style>