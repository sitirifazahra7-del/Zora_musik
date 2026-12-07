<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "paket".
 *
 * @property int $id_paket
 * @property string $nama_paket
 * @property float $harga
 * @property string $deskripsi
 * @property string|null $gambar
 * @property bool $is_active
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Pemesanan[] $pemesanans
 */
class Paket extends \yii\db\ActiveRecord
{
    /** @var \yii\web\UploadedFile|null */
    public $imageFile;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'paket';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['gambar'], 'default', 'value' => null],
            [['is_active'], 'default', 'value' => true],
            [['is_active'], 'boolean'],
            [['nama_paket', 'harga', 'deskripsi'], 'required'],
            [['harga'], 'number'],
            [['deskripsi'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['nama_paket'], 'string', 'max' => 100],
            [['gambar'], 'string', 'max' => 255],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => ['jpg', 'jpeg', 'png', 'webp'], 'maxSize' => 5 * 1024 * 1024, 'tooBig' => 'Ukuran foto paket maksimal 5 MB.', 'wrongExtension' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_paket' => 'Id Paket',
            'nama_paket' => 'Nama Paket',
            'harga' => 'Harga',
            'deskripsi' => 'Deskripsi',
            'gambar' => 'Gambar',
            'imageFile' => 'Foto Paket',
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
        return $this->hasMany(Pemesanan::class, ['id_paket' => 'id_paket']);
    }
}
