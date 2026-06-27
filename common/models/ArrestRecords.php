<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "arrest_records".
 *
 * @property int $id
 * @property int $criminal_id
 * @property int $officer_id
 * @property int $case_id
 * @property string $charges
 * @property string $arrest_date
 * @property string|null $location
 * @property string|null $notes
 *
 * @property Cases $case
 * @property Criminals $criminal
 * @property Officers $officer
 */
class ArrestRecords extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'arrest_records';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['location', 'notes'], 'default', 'value' => null],
            [['criminal_id', 'officer_id', 'case_id', 'charges', 'arrest_date'], 'required'],
            [['criminal_id', 'officer_id', 'case_id'], 'integer'],
            [['charges', 'notes'], 'string'],
            [['arrest_date'], 'safe'],
            [['location'], 'string', 'max' => 150],
            [['criminal_id'], 'exist', 'skipOnError' => true, 'targetClass' => Criminals::class, 'targetAttribute' => ['criminal_id' => 'id']],
            [['officer_id'], 'exist', 'skipOnError' => true, 'targetClass' => Officers::class, 'targetAttribute' => ['officer_id' => 'id']],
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
            'criminal_id' => 'Criminal ID',
            'officer_id' => 'Officer ID',
            'case_id' => 'Case ID',
            'charges' => 'Charges',
            'arrest_date' => 'Arrest Date',
            'location' => 'Location',
            'notes' => 'Notes',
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
     * Gets query for [[Criminal]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCriminal()
    {
        return $this->hasOne(Criminals::class, ['id' => 'criminal_id']);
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

}
