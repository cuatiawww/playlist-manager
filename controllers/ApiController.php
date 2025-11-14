<?php
namespace app\controllers;

use yii\rest\ActiveController;
use app\models\Playlist;
use yii\data\ActiveDataProvider;

class ApiController extends ActiveController
{
    public $modelClass = 'app\models\Playlist';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
            'cors' => [
                'Origin' => ['*'],
                'Access-Control-Request-Method' => ['GET'],
            ],
        ];
        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['index'], $actions['view']);
        return $actions;
    }

    // INDEX
   public function actionIndex()
{
    \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

    // AMBIL SEMUA PLAYLIST + SONGS SECARA MANUAL
    $playlists = Playlist::find()
        ->with('songs')
        ->all();

    // PAKSA `songs` MASUK JSON
    $result = [];
    foreach ($playlists as $playlist) {
        $data = $playlist->toArray();
        $data['songs'] = $playlist->songs; // PAKSA MASUK!
        $result[] = $data;
    }

    return $result;
}
public function actionView($id)
{
    \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    $playlist = Playlist::find()
        ->with('songs')
        ->where(['id' => $id])
        ->one();
    
    if (!$playlist) {
        throw new \yii\web\NotFoundHttpException();
    }
    
    // PAKSA RETURN DENGAN SONGS
    return [
        'id' => $playlist->id,
        'title' => $playlist->title,
        'description' => $playlist->description,
        'created_at' => $playlist->created_at,
        'updated_at' => $playlist->updated_at,
        'songs' => $playlist->songs, // Explicitly include
    ];
}

    // INI YANG WAJIB! PAKSA `songs` MASUK JSON
    public function extraFields()
    {
        return ['songs'];
    }
}