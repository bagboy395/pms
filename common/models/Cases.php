<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "cases".
 *
 * @property int $id
 * @property int $officer_id
 * @property string $case_number
 * @property string $title
 * @property string|null $description
 * @property string|null $status
 * @property string|null $priority
 * @property string $date_opened
 * @property string|null $date_closed
 *
 * @property ArrestRecords[] $arrestRecords
 * @property Evidence[] $evidences
 * @property Incidents[] $incidents
 * @property Officers $officer
 */
class Cases extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_OPEN = 'open';
    const STATUS_CLOSED = 'closed';
    const STATUS_PENDING = 'pending';
    const PRIORITY_LOW = 'low';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_HIGH = 'high';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cases';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description', 'date_closed'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'open'],
            [['priority'], 'default', 'value' => 'medium'],
            [['officer_id', 'case_number', 'title', 'date_opened'], 'required'],
            [['officer_id'], 'integer'],
            [['description', 'status', 'priority'], 'string'],
            [['date_opened', 'date_closed'], 'safe'],
            [['case_number'], 'string', 'max' => 30],
            [['title'], 'string', 'max' => 150],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            ['priority', 'in', 'range' => array_keys(self::optsPriority())],
            [['case_number'], 'unique'],
            [['officer_id'], 'exist', 'skipOnError' => true, 'targetClass' => Officers::class, 'targetAttribute' => ['officer_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'officer_id' => 'Officer ID',
            'case_number' => 'Case Number',
            'title' => 'Title',
            'description' => 'Description',
            'status' => 'Status',
            'priority' => 'Priority',
            'date_opened' => 'Date Opened',
            'date_closed' => 'Date Closed',
        ];
    }

    /**
     * Gets query for [[ArrestRecords]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getArrestRecords()
    {
        return $this->hasMany(ArrestRecords::class, ['case_id' => 'id']);
    }

    /**
     * Gets query for [[Evidences]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEvidences()
    {
        return $this->hasMany(Evidence::class, ['case_id' => 'id']);
    }

    /**
     * Gets query for [[Incidents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIncidents()
    {
        return $this->hasMany(Incidents::class, ['case_id' => 'id']);
    }

    /**
     * Gets query for [[Officer]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOfficer()
    {
        return $this->hasOne(Officers::class, ['id' => 'officer_id']);
    }


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_OPEN => 'open',
            self::STATUS_CLOSED => 'closed',
            self::STATUS_PENDING => 'pending',
        ];
    }

    /**
     * column priority ENUM value labels
     * @return string[]
     */
    public static function optsPriority()
    {
        return [
            self::PRIORITY_LOW => 'low',
            self::PRIORITY_MEDIUM => 'medium',
            self::PRIORITY_HIGH => 'high',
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
    public function isStatusOpen()
    {
        return $this->status === self::STATUS_OPEN;
    }

    public function setStatusToOpen()
    {
        $this->status = self::STATUS_OPEN;
    }

    /**
     * @return bool
     */
    public function isStatusClosed()
    {
        return $this->status === self::STATUS_CLOSED;
    }

    public function setStatusToClosed()
    {
        $this->status = self::STATUS_CLOSED;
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
     * @return string
     */
    public function displayPriority()
    {
        return self::optsPriority()[$this->priority];
    }

    /**
     * @return bool
     */
    public function isPriorityLow()
    {
        return $this->priority === self::PRIORITY_LOW;
    }

    public function setPriorityToLow()
    {
        $this->priority = self::PRIORITY_LOW;
    }

    /**
     * @return bool
     */
    public function isPriorityMedium()
    {
        return $this->priority === self::PRIORITY_MEDIUM;
    }

    public function setPriorityToMedium()
    {
        $this->priority = self::PRIORITY_MEDIUM;
    }

    /**
     * @return bool
     */
    public function isPriorityHigh()
    {
        return $this->priority === self::PRIORITY_HIGH;
    }

    public function setPriorityToHigh()
    {
        $this->priority = self::PRIORITY_HIGH;
    }

    /**
 * Gets query for [[Criminal]].
 * This links the criminal_id in your Cases table to the id in the Criminals table.
 *
 * @return \yii\db\ActiveQuery
 */
public function getCriminal()
{
    return $this->hasOne(Criminals::class, ['id' => 'criminal_id']);
}
}
