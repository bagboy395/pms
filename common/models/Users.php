<?php

namespace common\models;

use Yii;
use yii\web\IdentityInterface;

class Users extends \yii\db\ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'users';
    }

    public static function findByEmail($email) {
        return static::findOne(['email' => $email, 'status' => 1]);
    }

    public static function findIdentity($id) {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null) {
        return null;
    }

    public function getId() {
        return $this->user_id;
    }

    // --- IDENTITY INTERFACE COMPLIANCE ---

    public function getAuthKey()
    {
        // Fallback since you don't have an auth_key column
        return (string) $this->user_id;
    }

    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    public function setPassword($password)
    {
        $this->password = $password;
    }

    public function validatePassword($password)
    {
        return $this->password === $password;
    }

    // --- RULES & RELATIONS ---

    public function rules()
    {
        return [
            [['role_id'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 1],
            [['name', 'email', 'password'], 'required'],
            [['user_id', 'status', 'role_id'], 'integer'],
            [['created_at'], 'safe'],
            [['name', 'email'], 'string', 'max' => 100],
            [['password'], 'string', 'max' => 255],
            [['email'], 'unique'],
            [['user_id'], 'unique'],
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Roles::class, 'targetAttribute' => ['role_id' => 'role_id']],
        ];
    }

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

    public function getAuditLogs() { return $this->hasMany(AuditLogs::class, ['user_id' => 'user_id']); }
    public function getOfficers() { return $this->hasMany(Officers::class, ['user_id' => 'user_id']); }
    public function getRole() { return $this->hasOne(Roles::class, ['role_id' => 'role_id']); }
}