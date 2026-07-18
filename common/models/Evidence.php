<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "evidence".
 *
 * @property int $id
 * @property int $case_id
 * @property string $type
 * @property string|null $description
 * @property string|null $storage_location
 * @property string|null $date_collected
 * @property string|null $collected_by
 * @property string|null $status
 *
 * @property Cases $case
 */
class Evidence extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_STORED = 'stored';
    const STATUS_DESTROYED = 'destroyed';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'evidence';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description', 'storage_location', 'date_collected', 'collected_by'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'stored'],
            [['case_id', 'type'], 'required'],
            [['case_id'], 'integer'],
            [['description', 'status'], 'string'],
            [['date_collected'], 'safe'],
            [['type'], 'string', 'max' => 60],
            [['storage_location'], 'string', 'max' => 100],
            [['collected_by'], 'string', 'max' => 80],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['case_id'], 'exist', 'skipOnError' => true, 'targetClass' => Cases::class, 'targetAttribute' => ['case_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'case_id' => 'Case ID',
            'type' => 'Type',
            'description' => 'Description',
            'storage_location' => 'Storage Location',
            'date_collected' => 'Date Collected',
            'collected_by' => 'Collected By',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[Case]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCase()
    {
        return $this->hasOne(Cases::class, ['id' => 'case_id']);
    }


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_STORED => 'stored',
            self::STATUS_DESTROYED => 'destroyed',
        ];
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusStored()
    {
        return $this->status === self::STATUS_STORED;
    }

    public function setStatusToStored()
    {
        $this->status = self::STATUS_STORED;
    }

    /**
     * @return bool
     */
    public function isStatusDestroyed()
    {
        return $this->status === self::STATUS_DESTROYED;
    }

    public function setStatusToDestroyed()
    {
        $this->status = self::STATUS_DESTROYED;
    }
    public function getCollectedBy() // <-- Gii names it after the column
{
    return $this->hasOne(Officers::class, ['id' => 'collected_by']);
}
}
