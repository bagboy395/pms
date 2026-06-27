<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "complaints".
 *
 * @property int $id
 * @property string $full_name
 * @property string $contact
 * @property string $type
 * @property string $location
 * @property string $description
 * @property string|null $status
 * @property string $incident_date
 * @property string $created_at
 */
class Complaints extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_PENDING = 'pending';
    const STATUS_REVIEWED = 'reviewed';
    const STATUS_RESOLVED = 'resolved';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'complaints';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'default', 'value' => 'pending'],
            [['full_name', 'contact', 'type', 'location', 'description', 'incident_date'], 'required'],
            [['description', 'status'], 'string'],
            [['incident_date', 'created_at'], 'safe'],
            [['full_name'], 'string', 'max' => 100],
            [['contact'], 'string', 'max' => 20],
            [['type', 'location'], 'string', 'max' => 60],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'full_name' => 'Full Name',
            'contact' => 'Contact',
            'type' => 'Type',
            'location' => 'Location',
            'description' => 'Description',
            'status' => 'Status',
            'incident_date' => 'Incident Date',
            'created_at' => 'Created At',
        ];
    }


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_PENDING => 'pending',
            self::STATUS_REVIEWED => 'reviewed',
            self::STATUS_RESOLVED => 'resolved',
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
    public function isStatusPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function setStatusToPending()
    {
        $this->status = self::STATUS_PENDING;
    }

    /**
     * @return bool
     */
    public function isStatusReviewed()
    {
        return $this->status === self::STATUS_REVIEWED;
    }

    public function setStatusToReviewed()
    {
        $this->status = self::STATUS_REVIEWED;
    }

    /**
     * @return bool
     */
    public function isStatusResolved()
    {
        return $this->status === self::STATUS_RESOLVED;
    }

    public function setStatusToResolved()
    {
        $this->status = self::STATUS_RESOLVED;
    }
}
