<?php

declare(strict_types=1);

namespace app\models;

use Yii;
use yii\base\Model;
use yii\base\Security;

/**
 * LoginForm is the model behind the login form.
 *
 * @property-read User|null $user
 */
class LoginForm extends Model
{
    public string $email = '';
    public string $password = '';
    public string $verifyCode = '';
    public bool $rememberMe = true;

    private ?User $_user = null;
    private bool $_userLoaded = false;

    /**
     * Menerima Security service dari SiteController
     */
    public function __construct(
        private readonly ?Security $security = null,
        array $config = []
    ) {
        parent::__construct($config);
    }

    /**
     * @return array the validation rules.
     */
    public function rules(): array
    {
        return [
            [['email', 'password', 'verifyCode'], 'required', 'message' => '{attribute} wajib diisi.'],
            ['email', 'email', 'message' => 'Format email tidak valid.'],
            ['verifyCode', 'captcha'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'email' => 'Alamat Email',
            'password' => 'Kata Sandi',
            'verifyCode' => 'Kode CAPTCHA',
            'rememberMe' => 'Ingat Saya',
        ];
    }

    /**
     * Validates the password.
     */
    public function validatePassword(string $attribute, ?array $params = null): void
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Email atau password yang Anda masukkan salah.');
            }
        }
    }

    /**
     * Logs in a user using the provided email and password.
     * @return bool whether the user is logged in successfully
     */
    public function login(): bool
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600 * 24 * 30 : 0);
        }

        return false;
    }

    /**
     * Mencari user berdasarkan Email
     *
     * @return User|null
     */
    public function getUser(): ?User
    {
        if (!$this->_userLoaded) {
            $this->_user = User::findByEmail($this->email);
            $this->_userLoaded = true;
        }

        return $this->_user;
    }
}
