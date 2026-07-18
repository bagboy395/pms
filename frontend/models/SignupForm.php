<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\Users;

/**
 * Signup form
 */
class SignupForm extends Model
{
    
    public $email;
    public $password;
    public $name;


    /**
     * {@inheritdoc}
     */
  public function rules()
    {
        return [
            // Fix: You must list the fields as an array for the 'required' rule
            [['email', 'name', 'password'], 'required'],
            
            ['email', 'trim'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            // Ensure this targetClass matches your Users model namespace
            ['email', 'unique', 'targetClass' => '\common\models\Users', 'message' => 'This email address has already been taken.'],

            ['password', 'string', 'min' => Yii::$app->params['user.passwordMinLength']],
        ];
    }

    /**
     * Signs user up.
     *
     * @return bool whether the creating new account was successful and email was sent
     */
 public function signup()
{
    if (!$this->validate()) {
        return null;
    }

    $user = new \common\models\Users();
    
    // Map your form's 'name' attribute to the 'name' column in DB
    $user->name = $this->name; 
    $user->email = $this->email;
    $user->status = 1;
    $user->created_at = date('Y-m-d H:i:s');
    $user->setPassword($this->password);
    
    if ($user->save()) {
        return $user;
    } else {
        var_dump($user->getErrors());
        die();
    }
}

    /**
     * Sends confirmation email to user
     * @param User $user user model to with email should be send
     * @return bool whether the email was sent
     */
    protected function sendEmail($user)
    {
        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
                ['user' => $user]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($this->email)
            ->setSubject('Account registration at ' . Yii::$app->name)
            ->send();
    }

    
}
