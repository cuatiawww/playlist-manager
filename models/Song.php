<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "song".
 *
 * @property int $id
 * @property int $playlist_id
 * @property string $title
 * @property string $url
 * @property string $source
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Playlist $playlist
 */
class Song extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'song';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['playlist_id', 'title', 'url', 'source'], 'required'],
            [['playlist_id'], 'default', 'value' => null],
            [['playlist_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['title'], 'string', 'max' => 255],
            [['url'], 'string', 'max' => 500],
            [['source'], 'string', 'max' => 50],
            [['playlist_id'], 'exist', 'skipOnError' => true, 'targetClass' => Playlist::class, 'targetAttribute' => ['playlist_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'playlist_id' => 'Playlist ID',
            'title' => 'Title',
            'url' => 'Url',
            'source' => 'Source',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Playlist]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPlaylist()
    {
        return $this->hasOne(Playlist::class, ['id' => 'playlist_id']);
    }
public function behaviors()
{
    return [
        [
            'class' => \yii\behaviors\TimestampBehavior::class,
            'createdAtAttribute' => 'created_at',
            'updatedAtAttribute' => 'updated_at',
            'value' => function () {
                return date('Y-m-d H:i:s'); 
            },
        ],
    ];
}


}
