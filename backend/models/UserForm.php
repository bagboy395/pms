<?php
namespace backend\models;

use common\models\Users;
use yii\base\Model;

class UserForm extends Model{
    public $name;
    public $email;
    public $password;
    public $role_id;
    public $status;

    
public function rules()
{
    return[
        //name, email, password and role are required
        [['name','email','password','role_id'],'required'],

        //email must be valid format
        ['email','email'],

        //email must be unique in users table
        ['email','unique','targetClass' => Users::class, 'message' => 'This email is already taken.'],

        //password minimum 6 characters
        ['password', 'string', 'min' => 6],

        //role_id must be an int
        ['role_id','integer'],

        //status defaults to 1 (active)
        ['status','default', 'value' => 1],
    ];
}

public function createUser(){

  //only proceeds if form passes validation
  if(!$this->validate()){
    return null;
  } 
  //create a new Users record
 $user = new Users();
 $user->name = $this->name;
 $user->email = $this->email;
 $user->password = $this->password;
 $user->role_id = $this->role_id;
 $user->status = $this->status;

 //save to database and return result
 return $user->save() ? $user : null;
}
 
}
