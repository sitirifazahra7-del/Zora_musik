<?php

declare(strict_types=1);

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * RegisterForm adalah model untuk pendaftaran akun pelanggan baru Zora Musik
 */
class RegisterForm extends Model
{
    public string $nama = '';
    public string $email = '';
    public string $password = '';
    public string $password_repeat = '';
    public string $no_telepon = '';
    public string $alamat = '';
    public string $verifyCode = '';

    /**
     * @return array aturan validasi
     */
    public function rules(): array
    {
        return [
            [['nama', 'email', 'password', 'password_repeat', 'no_telepon', 'alamat', 'verifyCode'], 'required', 'message' => '{attribute} wajib diisi.'],
            ['email', 'email', 'message' => 'Format email tidak valid.'],
            ['verifyCode', 'captcha'],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'email', 'message' => 'Alamat email ini sudah terdaftar.'],
            [['password', 'password_repeat'], 'string', 'min' => 6, 'tooShort' => 'Password minimal 6 karakter.'],
            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Konfirmasi password tidak cocok dengan password.'],
            ['no_telepon', 'match', 'pattern' => '/^[0-9+\-\s()]{9,20}$/', 'message' => 'Nomor telepon tidak valid.'],
            [['nama'], 'string', 'max' => 100],
            [['alamat'], 'string'],
        ];
    }

    /**
     * @return array label atribut bahasa Indonesia
     */
    public function attributeLabels(): array
    {
        return [
            'nama' => 'Nama Lengkap',
            'email' => 'Alamat Email',
            'password' => 'Kata Sandi (Password)',
            'password_repeat' => 'Konfirmasi Kata Sandi',
            'no_telepon' => 'Nomor WhatsApp / Telepon',
            'alamat' => 'Alamat',
            'verifyCode' => 'Kode CAPTCHA',
        ];
    }

    /**
     * Mendaftarkan pelanggan baru ke database MySQL
     *
     * @return bool berhasil atau tidak
     */
    public function register(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        $user = new User();
        $user->nama = trim($this->nama);
        $user->email = strtolower(trim($this->email));
        $user->password = password_hash($this->password, PASSWORD_BCRYPT);
        $user->no_telepon = trim($this->no_telepon);
        $user->alamat = trim($this->alamat);
        $user->role = 'pelanggan'; // Default selalu pelanggan

        return $user->save(false);
    }
}
