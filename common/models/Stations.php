<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "stations".
 *
 * @property int $id
 * @property string $name
 * @property string $location
 * @property string|null $phone
 * @property string $created_at
 *
 * @property Officers[] $officers
 */
class Stations extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'stations';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['phone'], 'default', 'value' => null],
            [['name', 'location'], 'required'],
            [['created_at'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['location'], 'string', 'max' => 150],
            [['phone'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'location' => 'Location',
            'phone' => 'Phone',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Officers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOfficers()
    {
        return $this->hasMany(Officers::class, ['station_id' => 'id']);
    }

}
