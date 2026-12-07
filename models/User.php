<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * Model User terhubung ke tabel MySQL 'users'
 * @property int $id_user
 * @property string $nama
 * @property string $email
 * @property string $password
 * @property string $no_telepon
 * @property string|null $alamat
 * @property string $role
 */
class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'users';
    }

    public static function findIdentity($id)
    {
        return static::findOne(['id_user' => $id]);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByEmail($email)
    {
        return static::findOne(['email' => $email]);
    }

    public function getId()
    {
        return $this->id_user;
    }

    public function getAuthKey()
    {
        return md5((string)$this->id_user . (string)$this->email);
    }

    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }


    // Memvalidasi password hash (atau plain text untuk data awal)
    public function validatePassword($password)
    {
        if (password_verify($password, $this->password)) {
            return true;
        }
        return $this->password === $password;
    }

    // Cek apakah user adalah Admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Cek apakah user adalah Pelanggan
    public function isPelanggan()
    {
        return $this->role === 'pelanggan';
    }
}
