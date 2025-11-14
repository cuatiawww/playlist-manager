<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\SongSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Daftar Lagu';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="song-index">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0"><i class="fas fa-music me-2"></i> <?= Html::encode($this->title) ?></h5>
            <?= Html::a('<i class="fas fa-plus"></i> Tambah', ['create'], ['class' => 'btn btn-light btn-sm']) ?>
        </div>

        <div class="card-body border-bottom py-3">
            <?php Pjax::begin(['id' => 'pjax-search']) ?>
            <?= Html::beginForm(['index'], 'get', ['class' => 'd-flex gap-2']) ?>
                <?= Html::textInput('SongSearch[title]', $searchModel->title ?? '', [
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
                    ],
                    [
                        'attribute' => 'playlist_id',
                        'label' => 'Playlist',
                        'value' => fn($m) => $m->playlist ? Html::a(Html::encode($m->playlist->title), ['playlist/view', 'id' => $m->playlist_id], ['class' => 'text-decoration-none']) : '—',
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'url',
                        'format' => 'raw',
                        'value' => fn($m) => $m->url
                            ? Html::a('<i class="fas fa-play"></i>', $m->url, ['target' => '_blank', 'class' => 'btn btn-sm btn-outline-primary', 'data-pjax' => 0])
                            : '—',
                        'contentOptions' => ['class' => 'text-center'],
                        'headerOptions' => ['width' => '60'],
                    ],
                    [
                        'attribute' => 'source',
                        'format' => 'raw',
                        'value' => function ($m) {
                            $map = ['youtube'=>'YouTube bg-danger', 'spotify'=>'Spotify bg-success'];
                            $key = strtolower($m->source ?? '');
                            $data = $map[$key] ?? 'Lain bg-secondary';
                            [$label, $class] = explode(' ', $data, 2);
                            return "<span class='badge $class text-white px-2 py-1'>$label</span>";
                        },
                        'contentOptions' => ['class' => 'text-center'],
                        'headerOptions' => ['width' => '80'],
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