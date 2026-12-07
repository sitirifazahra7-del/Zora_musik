<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "users".
 *
 * @property int $id_user
 * @property string $nama
 * @property string $email
 * @property string $password
 * @property string $no_telepon
 * @property string|null $alamat
 * @property string $role
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Pemesanan[] $pemesanans
 */
class Users extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const ROLE_ADMIN = 'admin';
    const ROLE_PELANGGAN = 'pelanggan';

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
    public function rules()
    {
        return [
            [['alamat'], 'default', 'value' => null],
            [['role'], 'default', 'value' => 'pelanggan'],
            [['nama', 'email', 'password', 'no_telepon'], 'required'],
            [['alamat', 'role'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['nama', 'email'], 'string', 'max' => 100],
            [['password'], 'string', 'max' => 255],
            [['no_telepon'], 'string', 'max' => 20],
            ['role', 'in', 'range' => array_keys(self::optsRole())],
            [['email'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_user' => 'Id User',
            'nama' => 'Nama',
            'email' => 'Email',
            'password' => 'Password',
            'no_telepon' => 'No Telepon',
            'alamat' => 'Alamat',
            'role' => 'Role',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Pemesanans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPemesanans()
    {
        return $this->hasMany(Pemesanan::class, ['id_user' => 'id_user']);
    }


    /**
     * column role ENUM value labels
     * @return string[]
     */
    public static function optsRole()
    {
        return [
            self::ROLE_ADMIN => 'admin',
            self::ROLE_PELANGGAN => 'pelanggan',
        ];
    }

    /**
     * @return string
     */
    public function displayRole()
    {
        return self::optsRole()[$this->role];
    }

    /**
     * @return bool
     */
    public function isRoleAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function setRoleToAdmin()
    {
        $this->role = self::ROLE_ADMIN;
    }

    /**
     * @return bool
     */
    public function isRolePelanggan()
    {
        return $this->role === self::ROLE_PELANGGAN;
    }

    public function setRoleToPelanggan()
    {
        $this->role = self::ROLE_PELANGGAN;
    }
}
