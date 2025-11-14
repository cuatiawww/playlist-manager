<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Song $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Songs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="song-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id',
        'playlist_id',
        'title',
        [
            'attribute' => 'url',
            'format' => 'raw',
            'value' => function($model) {
                return Html::a('🔗 Open Link', $model->url, [
                    'target' => '_blank',
                    'class' => 'btn btn-sm btn-primary'
                ]);
            },
        ],
        'source',
        'created_at',
        'updated_at',
    ],
]) ?>


</div>
