<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Playlist;

/** @var yii\web\View $this */
/** @var app\models\Song $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="song-form card shadow-sm border-0">
    <div class="card-body">

        <?php $form = ActiveForm::begin(['options' => ['class' => 'needs-validation']]); ?>

        <!-- Playlist Dropdown -->
        <?= $form->field($model, 'playlist_id')->dropDownList(
            ArrayHelper::map(Playlist::find()->orderBy('title')->all(), 'id', 'title'),
            [
                'prompt' => '-- Pilih Playlist --',
                'class' => 'form-select',
                'required' => true
            ]
        )->label('Playlist') ?>

        <!-- Title -->
        <?= $form->field($model, 'title')->textInput([
            'maxlength' => true,
            'class' => 'form-control',
            'placeholder' => 'Masukkan judul lagu',
            'required' => true
        ])->label('Judul Lagu') ?>

        <!-- URL -->
        <?= $form->field($model, 'url')->textInput([
            'maxlength' => true,
            'class' => 'form-control',
            'placeholder' => 'https://www.youtube.com/watch?v=...',
            'required' => true
        ])->label('URL Lagu') ?>

        <!-- Source Dropdown -->
        <?= $form->field($model, 'source')->dropDownList(
            [
                'youtube' => 'YouTube',
                'spotify' => 'Spotify',
                'soundcloud' => 'SoundCloud',
            ],
            [
                'prompt' => '-- Pilih Sumber --',
                'class' => 'form-select',
                'required' => true
            ]
        )->label('Sumber') ?>

        <div class="d-flex gap-2 mt-4">
            <?= Html::submitButton(
                $model->isNewRecord ? '<i class="fas fa-save"></i> Simpan' : '<i class="fas fa-edit"></i> Update',
                ['class' => 'btn btn-success']
            ) ?>
            <?= Html::a('<i class="fas fa-arrow-left"></i> Kembali', ['index'], ['class' => 'btn btn-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>