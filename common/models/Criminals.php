<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "criminals".
 *
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string|null $dob
 * @property string|null $gender
 * @property string|null $nationality
 * @property string|null $id_number
 * @property string|null $status
 * @property string $created_at
 *
 * @property ArrestRecords[] $arrestRecords
 */
class Criminals extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const GENDER_MALE = 'male';
    const GENDER_FEMALE = 'female';
    const GENDER_OTHER = 'other';
    const STATUS_ACTIVE = 'active';
    const STATUS_INCARCERATED = 'incarcerated';
    const STATUS_RELEASED = 'released';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'criminals';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['dob', 'gender', 'nationality', 'id_number'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'active'],
            [['first_name', 'last_name'], 'required'],
            [['dob', 'created_at'], 'safe'],
            [['gender', 'status'], 'string'],
            [['first_name', 'last_name'], 'string', 'max' => 80],
            [['nationality'], 'string', 'max' => 60],
            [['id_number'], 'string', 'max' => 30],
            ['gender', 'in', 'range' => array_keys(self::optsGender())],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['id_number'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'dob' => 'Dob',
            'gender' => 'Gender',
            'nationality' => 'Nationality',
            'id_number' => 'Id Number',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[ArrestRecords]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getArrestRecords()
    {
        return $this->hasMany(ArrestRecords::class, ['criminal_id' => 'id']);
    }


    /**
     * column gender ENUM value labels
     * @return string[]
     */
    public static function optsGender()
    {
        return [
            self::GENDER_MALE => 'male',
            self::GENDER_FEMALE => 'female',
            self::GENDER_OTHER => 'other',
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
            self::STATUS_INCARCERATED => 'incarcerated',
            self::STATUS_RELEASED => 'released',
        ];
    }

    /**
     * @return string
     */
    public function displayGender()
    {
        return self::optsGender()[$this->gender];
    }

    /**
     * @return bool
     */
    public function isGenderMale()
    {
        return $this->gender === self::GENDER_MALE;
    }

    public function setGenderToMale()
    {
        $this->gender = self::GENDER_MALE;
    }

    /**
     * @return bool
     */
    public function isGenderFemale()
    {
        return $this->gender === self::GENDER_FEMALE;
    }

    public function setGenderToFemale()
    {
        $this->gender = self::GENDER_FEMALE;
    }

    /**
     * @return bool
     */
    public function isGenderOther()
    {
        return $this->gender === self::GENDER_OTHER;
    }

    public function setGenderToOther()
    {
        $this->gender = self::GENDER_OTHER;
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
    public function isStatusIncarcerated()
    {
        return $this->status === self::STATUS_INCARCERATED;
    }

    public function setStatusToIncarcerated()
    {
        $this->status = self::STATUS_INCARCERATED;
    }

    /**
     * @return bool
     */
    public function isStatusReleased()
    {
        return $this->status === self::STATUS_RELEASED;
    }

    public function setStatusToReleased()
    {
        $this->status = self::STATUS_RELEASED;
    }
}
