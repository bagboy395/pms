<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "officers".
 *
 * @property int $id
 * @property int $user_id
 * @property int $station_id
 * @property string $badge_number
 * @property string|null $rank
 * @property string $first_name
 * @property string $last_name
 * @property string|null $phone
 * @property string|null $status
 * @property string|null $hire_date
 *
 * @property ArrestRecords[] $arrestRecords
 * @property Cases[] $cases
 * @property Incidents[] $incidents
 * @property Stations $station
 * @property Users $user
 */
class Officers extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const RANK_CONSTABLE = 'constable';
    const RANK_SERGEANT = 'sergeant';
    const RANK_INSPECTOR = 'inspector';
    const RANK_SUPERINTENDENT = 'superintendent';
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'officers';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['rank', 'phone', 'hire_date'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'active'],
            [['user_id', 'station_id', 'badge_number', 'first_name', 'last_name'], 'required'],
            [['user_id', 'station_id'], 'integer'],
            [['rank', 'status'], 'string'],
            [['hire_date'], 'safe'],
            [['badge_number', 'phone'], 'string', 'max' => 20],
            [['first_name', 'last_name'], 'string', 'max' => 80],
            ['rank', 'in', 'range' => array_keys(self::optsRank())],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['badge_number'], 'unique'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'user_id']],
            [['station_id'], 'exist', 'skipOnError' => true, 'targetClass' => Stations::class, 'targetAttribute' => ['station_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'station_id' => 'Station ID',
            'badge_number' => 'Badge Number',
            'rank' => 'Rank',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'phone' => 'Phone',
            'status' => 'Status',
            'hire_date' => 'Hire Date',
        ];
    }

    /**
     * Gets query for [[ArrestRecords]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getArrestRecords()
    {
        return $this->hasMany(ArrestRecords::class, ['officer_id' => 'id']);
    }

    /**
     * Gets query for [[Cases]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCases()
    {
        return $this->hasMany(Cases::class, ['officer_id' => 'id']);
    }

    /**
     * Gets query for [[Incidents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIncidents()
    {
        return $this->hasMany(Incidents::class, ['officer_id' => 'id']);
    }

    /**
     * Gets query for [[Station]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStation()
    {
        return $this->hasOne(Stations::class, ['id' => 'station_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['user_id' => 'user_id']);
    }


    /**
     * column rank ENUM value labels
     * @return string[]
     */
    public static function optsRank()
    {
        return [
            self::RANK_CONSTABLE => 'constable',
            self::RANK_SERGEANT => 'sergeant',
            self::RANK_INSPECTOR => 'inspector',
            self::RANK_SUPERINTENDENT => 'superintendent',
        ];
    }

    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_ACTIVE => 'active',
            self::STATUS_INACTIVE => 'inactive',
        ];
    }

    /**
     * @return string
     */
    public function displayRank()
    {
        return self::optsRank()[$this->rank];
    }

    /**
     * @return bool
     */
    public function isRankConstable()
    {
        return $this->rank === self::RANK_CONSTABLE;
    }

    public function setRankToConstable()
    {
        $this->rank = self::RANK_CONSTABLE;
    }

    /**
     * @return bool
     */
    public function isRankSergeant()
    {
        return $this->rank === self::RANK_SERGEANT;
    }

    public function setRankToSergeant()
    {
        $this->rank = self::RANK_SERGEANT;
    }

    /**
     * @return bool
     */
    public function isRankInspector()
    {
        return $this->rank === self::RANK_INSPECTOR;
    }

    public function setRankToInspector()
    {
        $this->rank = self::RANK_INSPECTOR;
    }

    /**
     * @return bool
     */
    public function isRankSuperintendent()
    {
        return $this->rank === self::RANK_SUPERINTENDENT;
    }

    public function setRankToSuperintendent()
    {
        $this->rank = self::RANK_SUPERINTENDENT;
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
    public function isStatusActive()
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function setStatusToActive()
    {
        $this->status = self::STATUS_ACTIVE;
    }

    /**
     * @return bool
     */
    public function isStatusInactive()
    {
        return $this->status === self::STATUS_INACTIVE;
    }

    public function setStatusToInactive()
    {
        $this->status = self::STATUS_INACTIVE;
    }
}
