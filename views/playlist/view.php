<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\DetailView;
use yii\data\ActiveDataProvider;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\Playlist $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Playlist', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="playlist-view">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i> <?= Html::encode($this->title) ?></h5>
            <div>
                <?= Html::a('<i class="fas fa-edit"></i>', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-warning me-1']) ?>
                <?= Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-sm btn-danger',
                    'data-confirm' => 'Yakin?', 'data-method' => 'post'
                ]) ?>
            </div>
        </div>
        <div class="card-body">
            <?= DetailView::widget([
                'model' => $model,
                'options' => ['class' => 'table table-sm table-borderless mb-0'],
                'attributes' => [
                    ['attribute' => 'title', 'value' => '<strong>' . Html::encode($model->title) . '</strong>', 'format' => 'raw'],
                    ['attribute' => 'description', 'format' => 'ntext'],
                    ['attribute' => 'created_at', 'format' => ['date', 'php:d M Y']],
                ],
            ]) ?>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0"><i class="fas fa-music me-2"></i> Lagu <span class="badge bg-light text-dark ms-2"><?= $model->getSongs()->count() ?></span></h5>
            <?= Html::a('<i class="fas fa-plus"></i> Tambah', ['song/create', 'playlist_id' => $model->id], ['class' => 'btn btn-light btn-sm']) ?>
        </div>

        <div class="table-responsive">
            <?php Pjax::begin(['id' => 'pjax-songs']) ?>
            <?= GridView::widget([
                'dataProvider' => new ActiveDataProvider([
                    'query' => $model->getSongs(),
                    'pagination' => ['pageSize' => 10],
                ]),
                'layout' => "{items}\n<div class='card-footer bg-light py-2'>
                    <small class='text-muted'>{summary}</small>
                    <div class='float-end'>{pager}</div>
                </div>",
                'tableOptions' => ['class' => 'table table-sm table-hover align-middle mb-0'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn', 'headerOptions' => ['width' => '40']],

                    [
                        'attribute' => 'title',
                        'format' => 'raw',
                        'value' => fn($m) => Html::a(Html::encode($m->title), ['song/view', 'id' => $m->id], ['class' => 'text-primary text-decoration-none fw-medium']),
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
                        'controller' => 'song',
                        'template' => '{update} {delete}',
                        'buttons' => [
                            'update' => fn($url) => Html::a('<i class="fas fa-edit"></i>', $url, ['class' => 'btn btn-sm btn-outline-warning']),
                            'delete' => fn($url) => Html::a('<i class="fas fa-trash"></i>', $url, [
                                'class' => 'btn btn-sm btn-outline-danger',
                                'data-confirm' => 'Yakin?', 'data-method' => 'post'
                            ]),
                        ],
                        'contentOptions' => ['class' => 'text-center'],
                        'headerOptions' => ['width' => '70'],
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