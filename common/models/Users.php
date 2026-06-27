<?php

namespace common\models;

use Yii;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "users".
 *
 * @property int $user_id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property int|null $status
 * @property string $created_at
 * @property int|null $role_id
 *
 * @property AuditLogs[] $auditLogs
 * @property Officers[] $officers
 * @property Roles $role
 */

class Users extends \yii\db\ActiveRecord Implements IdentityInterface
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'users';
    }

    /**
     * {@inheritdoc}
     */
    
    // find users by email main
    public static function findByEmail($email){
        return static::findOne(['email'=>$email,'status'=>1]);
    }


    // find user by their ID(used to keep you logged in via session)
    public static function findIdentity($id){
        return static::findOne($id);

    }

    //finds identity by given access token(we leave empty as we arent using API tokens yet)
    public static function findIdentityByAccessToken($token,$type=null){
        return null;
    } 

    // telling yii which column is the primary key
    public function getId(){
        return $this->user_id; 
    }

    //returns remember me key for validation from your DB
    public function getAuthKey(){
        return $this->auth_key;
    }

    //validates auth key
    public function validateAuthKey($authKey){
        return $this->getAuthKey() === $authKey;
    }

    //check if password in the form matches the DB password
    public function validatePassword($password){
        return $this->password === $password; //comparing plain text for now
    }




    public function rules()
    {
        return [
            [['role_id'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 1],
            [[ 'name', 'email', 'password'], 'required'],
            [['user_id', 'status', 'role_id'], 'integer'],
            [['created_at'], 'safe'],
            [['name', 'email'], 'string', 'max' => 100],
            [['password'], 'string', 'max' => 255],
            [['email'], 'unique'],
            [['user_id'], 'unique'],
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Roles::class, 'targetAttribute' => ['role_id' => 'role_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'user_id' => 'User ID',
            'name' => 'Name',
            'email' => 'Email',
            'password' => 'Password',
            'status' => 'Status',
            'created_at' => 'Created At',
            'role_id' => 'Role ID',
        ];
    }

    /**
     * Gets query for [[AuditLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuditLogs()
    {
        return $this->hasMany(AuditLogs::class, ['user_id' => 'user_id']);
    }

    /**
     * Gets query for [[Officers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOfficers()
    {
        return $this->hasMany(Officers::class, ['user_id' => 'user_id']);
    }

    /**
     * Gets query for [[Role]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRole()
    {
        return $this->hasOne(Roles::class, ['role_id' => 'role_id']);
    }

}
