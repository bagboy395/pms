<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "incidents".
 *
 * @property int $id
 * @property int $case_id
 * @property int $officer_id
 * @property string $type
 * @property string|null $description
 * @property string|null $location
 * @property string $incident_date
 * @property string $created_at
 *
 * @property Cases $case
 * @property Officers $officer
 */
class Incidents extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'incidents';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description', 'location'], 'default', 'value' => null],
            [['case_id', 'officer_id', 'type', 'incident_date'], 'required'],
            [['case_id', 'officer_id'], 'integer'],
            [['description'], 'string'],
            [['incident_date', 'created_at'], 'safe'],
            [['type'], 'string', 'max' => 60],
            [['location'], 'string', 'max' => 150],
            [['case_id'], 'exist', 'skipOnError' => true, 'targetClass' => Cases::class, 'targetAttribute' => ['case_id' => 'id']],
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
            'case_id' => 'Case ID',
            'officer_id' => 'Officer ID',
            'type' => 'Type',
            'description' => 'Description',
            'location' => 'Location',
            'incident_date' => 'Incident Date',
            'created_at' => 'Created At',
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
     * Gets query for [[Officer]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOfficer()
    {
        return $this->hasOne(Officers::class, ['id' => 'officer_id']);
    }

}
