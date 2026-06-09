<?php

namespace common\models;

use common\models\User;
use Yii;
use yii\base\Model;
use frontend\models\Artista;
use frontend\models\Ouvinte;
use backend\models\Admin;



/**
 * Signup form
 */
class SignupForm extends Model
{
    public $username;
    public $email;
    public $password;
    public $role;
    public $nickname;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['username', 'trim'],
            ['username', 'required'],
            ['username', 'unique', 'targetClass' => '\common\models\User', 'message' => 'This username has already been taken.'],
            ['username', 'string', 'min' => 2, 'max' => 255],

            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => '\common\models\User', 'message' => 'This email address has already been taken.'],

            ['password', 'required'],
            ['password', 'string', 'min' => Yii::$app->params['user.passwordMinLength']],

            ['nickname', 'required'],
            ['nickname', 'string', 'max' => 255],



            ['role', 'required'], // O tipo de role é obrigatório
            ['role', 'in', 'range' => ['ouvinte', 'artista', 'admin'], 'message' => 'Select a valid role.'],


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

        // Create user
        $user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->setPassword($this->password);
        $user->generateAuthKey();
        $user->status = 10;  // Active user
        $user->generateEmailVerificationToken();
        if ($this->role == 'admin') {
            return false;
        }

        // Save user
        if ($user->save()) {
            // After saving, assign the role
            $auth = Yii::$app->authManager;
            $role = $auth->getRole($this->role);
            if ($role) {
                $auth->assign($role, $user->getId());
            }

            // Role-based logic
            if ($this->role == 'artista') {
                // Create record in the 'artistas' table
                $artista = new Artista();
                $ouvinte = new Ouvinte();
                $ouvinte->id = $user->id;
                $ouvinte->nickname = $this->nickname;
                $ouvinte->save();
                $artista->id = $user->id;
                $artista->saldo = 0;// Foreign key
                // Add other artista-specific data if required
                $artista->save();

            } elseif ($this->role == 'ouvinte') {
                // Create record in the 'ouvintes' table
                $ouvinte = new Ouvinte();
                $ouvinte->nickname = $this->nickname;
                $ouvinte->id = $user->id;  // Foreign key
                // Add other ouvinte-specific data if required
                $ouvinte->save();
            }

            return $this->sendEmail($user);  // Send email verification
        }

        return false;  // If user saving fails
    }

    public function signupBackend()
    {
        if (!$this->validate()) {
            return null;
        }

        // Create user
        $user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->setPassword($this->password);
        $user->generateAuthKey();
        $user->status = 10;  // Active user
        $user->generateEmailVerificationToken();


        // Save user
        if ($user->save()) {
            // After saving, assign the role
            $auth = Yii::$app->authManager;
            $role = $auth->getRole($this->role);
            if ($role) {
                $auth->assign($role, $user->getId());
            }

            if ($this->role == 'admin') {
                $admin = new Admin();
                $admin->nome = $this->nickname;
                $admin->id = $user->id;
                $admin->save();

                return $this->sendEmail($user);

            }

            // Role-based logic
            if ($this->role == 'artista') {
                // Create record in the 'artistas' table
                $artista = new Artista();
                $ouvinte = new Ouvinte();
                $ouvinte->id = $user->id;
                $ouvinte->nickname = $this->nickname;
                $ouvinte->save();
                $artista->id = $user->id;
                $artista->saldo = 0;// Foreign key
                // Add other artista-specific data if required
                $artista->save();

                return $this->sendEmail($user);

            } elseif ($this->role == 'ouvinte') {
                // Create record in the 'ouvintes' table
                $ouvinte = new Ouvinte();
                $ouvinte->nickname = $this->nickname;
                $ouvinte->id = $user->id;  // Foreign key
                // Add other ouvinte-specific data if required
                $ouvinte->save();

                return $this->sendEmail($user);
            }
            return false;
        }

    }
        /**
         * Sends confirmation email to user
         * @param User $user user model to with email should be send
         * @return bool whether the email was sent
         */
        protected
        function sendEmail($user)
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
