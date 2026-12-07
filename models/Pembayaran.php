<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "pembayaran".
 *
 * @property int $id_pembayaran
 * @property int $id_pemesanan
 * @property string $jenis_pembayaran
 * @property float $jumlah_bayar
 * @property string $bukti_transfer
 * @property string $status_verifikasi
 * @property string|null $catatan_admin
 * @property string $tanggal_bayar
 * @property string|null $tanggal_verifikasi
 *
 * @property Pemesanan $pemesanan
 */
class Pembayaran extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const JENIS_PEMBAYARAN_DP = 'DP';
    const JENIS_PEMBAYARAN_PELUNASAN = 'Pelunasan';
    const STATUS_VERIFIKASI_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';
    const STATUS_VERIFIKASI_DITERIMA = 'diterima';
    const STATUS_VERIFIKASI_DITOLAK = 'ditolak';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pembayaran';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['catatan_admin', 'tanggal_verifikasi'], 'default', 'value' => null],
            [['status_verifikasi'], 'default', 'value' => 'menunggu_verifikasi'],
            [['id_pemesanan', 'jenis_pembayaran', 'jumlah_bayar', 'bukti_transfer'], 'required'],
            [['id_pemesanan'], 'integer'],
            [['jenis_pembayaran', 'status_verifikasi', 'catatan_admin'], 'string'],
            [['jumlah_bayar'], 'number'],
            [['tanggal_bayar', 'tanggal_verifikasi'], 'safe'],
            [['bukti_transfer'], 'string', 'max' => 255],
            ['jenis_pembayaran', 'in', 'range' => array_keys(self::optsJenisPembayaran())],
            ['status_verifikasi', 'in', 'range' => array_keys(self::optsStatusVerifikasi())],
            [['id_pemesanan'], 'exist', 'skipOnError' => true, 'targetClass' => Pemesanan::class, 'targetAttribute' => ['id_pemesanan' => 'id_pemesanan']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_pembayaran' => 'Id Pembayaran',
            'id_pemesanan' => 'Id Pemesanan',
            'jenis_pembayaran' => 'Jenis Pembayaran',
            'jumlah_bayar' => 'Jumlah Bayar',
            'bukti_transfer' => 'Bukti Transfer',
            'status_verifikasi' => 'Status Verifikasi',
            'catatan_admin' => 'Catatan Admin',
            'tanggal_bayar' => 'Tanggal Bayar',
            'tanggal_verifikasi' => 'Tanggal Verifikasi',
        ];
    }

    /**
     * Gets query for [[Pemesanan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPemesanan()
    {
        return $this->hasOne(Pemesanan::class, ['id_pemesanan' => 'id_pemesanan']);
    }


    /**
     * column jenis_pembayaran ENUM value labels
     * @return string[]
     */
    public static function optsJenisPembayaran()
    {
        return [
            self::JENIS_PEMBAYARAN_DP => 'DP',
            self::JENIS_PEMBAYARAN_PELUNASAN => 'Pelunasan',
        ];
    }

    /**
     * column status_verifikasi ENUM value labels
     * @return string[]
     */
    public static function optsStatusVerifikasi()
    {
        return [
            self::STATUS_VERIFIKASI_MENUNGGU_VERIFIKASI => 'menunggu_verifikasi',
            self::STATUS_VERIFIKASI_DITERIMA => 'diterima',
            self::STATUS_VERIFIKASI_DITOLAK => 'ditolak',
        ];
    }

    /**
     * @return string
     */
    public function displayJenisPembayaran()
    {
        return self::optsJenisPembayaran()[$this->jenis_pembayaran];
    }

    /**
     * @return bool
     */
    public function isJenisPembayaranDp()
    {
        return $this->jenis_pembayaran === self::JENIS_PEMBAYARAN_DP;
    }

    public function setJenisPembayaranToDp()
    {
        $this->jenis_pembayaran = self::JENIS_PEMBAYARAN_DP;
    }

    /**
     * @return bool
     */
    public function isJenisPembayaranPelunasan()
    {
        return $this->jenis_pembayaran === self::JENIS_PEMBAYARAN_PELUNASAN;
    }

    public function setJenisPembayaranToPelunasan()
    {
        $this->jenis_pembayaran = self::JENIS_PEMBAYARAN_PELUNASAN;
    }

    /**
     * @return string
     */
    public function displayStatusVerifikasi()
    {
        return self::optsStatusVerifikasi()[$this->status_verifikasi];
    }

    /**
     * @return bool
     */
    public function isStatusVerifikasiMenungguverifikasi()
    {
        return $this->status_verifikasi === self::STATUS_VERIFIKASI_MENUNGGU_VERIFIKASI;
    }

    public function setStatusVerifikasiToMenungguverifikasi()
    {
        $this->status_verifikasi = self::STATUS_VERIFIKASI_MENUNGGU_VERIFIKASI;
    }

    /**
     * @return bool
     */
    public function isStatusVerifikasiDiterima()
    {
        return $this->status_verifikasi === self::STATUS_VERIFIKASI_DITERIMA;
    }

    public function setStatusVerifikasiToDiterima()
    {
        $this->status_verifikasi = self::STATUS_VERIFIKASI_DITERIMA;
    }

    /**
     * @return bool
     */
    public function isStatusVerifikasiDitolak()
    {
        return $this->status_verifikasi === self::STATUS_VERIFIKASI_DITOLAK;
    }

    public function setStatusVerifikasiToDitolak()
    {
        $this->status_verifikasi = self::STATUS_VERIFIKASI_DITOLAK;
    }
}
