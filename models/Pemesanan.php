<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "pemesanan".
 *
 * @property int $id_pemesanan
 * @property int $id_user
 * @property int $id_paket
 * @property string $tanggal_pemesanan
 * @property string $tanggal_acara
 * @property string|null $waktu_mulai
 * @property int|null $durasi_jam
 * @property string $lokasi_acara
 * @property string|null $nama_acara
 * @property string|null $catatan_acara
 * @property float $total_biaya
 * @property string $jenis_pembayaran_awal
 * @property string $metode_pembayaran
 * @property string|null $batas_pembayaran
 * @property bool $admin_confirmed
 * @property string $status_pemesanan
 * @property int|null $rating
 * @property string|null $ulasan
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Paket $paket
 * @property Pembayaran[] $pembayarans
 * @property Users $user
 */
class Pemesanan extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_PEMESANAN_MENUNGGU_DP = 'menunggu_dp';
    const STATUS_PEMESANAN_DP_DITERIMA = 'dp_diterima';
    const STATUS_PEMESANAN_MENUNGGU_PELUNASAN = 'menunggu_pelunasan';
    const STATUS_PEMESANAN_LUNAS = 'lunas';
    const STATUS_PEMESANAN_SELESAI = 'selesai';
    const STATUS_PEMESANAN_DIBATALKAN = 'dibatalkan';
    const METODE_PEMBAYARAN_TRANSFER_BANK = 'transfer_bank';
    const METODE_PEMBAYARAN_E_WALLET = 'e_wallet';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pemesanan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['catatan_acara', 'nama_acara', 'rating', 'ulasan'], 'default', 'value' => null],
            [['jenis_pembayaran_awal'], 'default', 'value' => 'DP'],
            [['metode_pembayaran'], 'default', 'value' => self::METODE_PEMBAYARAN_TRANSFER_BANK],
            [['admin_confirmed'], 'default', 'value' => false],
            [['admin_confirmed'], 'boolean'],
            [['durasi_jam'], 'default', 'value' => 3],
            [['status_pemesanan'], 'default', 'value' => 'menunggu_dp'],
            [['id_user', 'id_paket', 'tanggal_acara', 'lokasi_acara', 'nama_acara', 'jenis_pembayaran_awal', 'metode_pembayaran', 'total_biaya'], 'required'],
            [['waktu_mulai', 'durasi_jam'], 'required'],
            [['id_user', 'id_paket'], 'integer'],
            [['rating'], 'integer', 'min' => 1, 'max' => 5],
            [['durasi_jam'], 'integer', 'min' => 1, 'max' => 24],
            [['tanggal_pemesanan', 'tanggal_acara', 'created_at', 'updated_at'], 'safe'],
            [['batas_pembayaran'], 'safe'],
            [['waktu_mulai'], 'match', 'pattern' => '/^(?:[01]\d|2[0-3]):[0-5]\d$/'],
            [['lokasi_acara', 'catatan_acara', 'ulasan', 'status_pemesanan'], 'string'],
            [['nama_acara'], 'string', 'max' => 150],
            [['jenis_pembayaran_awal'], 'in', 'range' => ['DP', 'Lunas']],
            [['metode_pembayaran'], 'in', 'range' => [self::METODE_PEMBAYARAN_TRANSFER_BANK, self::METODE_PEMBAYARAN_E_WALLET]],
            [['total_biaya'], 'number'],
            ['status_pemesanan', 'in', 'range' => array_keys(self::optsStatusPemesanan())],
            [['id_paket'], 'exist', 'skipOnError' => true, 'targetClass' => Paket::class, 'targetAttribute' => ['id_paket' => 'id_paket']],
            [['id_user'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_user' => 'id_user']],
            ['tanggal_acara', 'validateTanggalAcara'],
        ];
    }

    /**
     * Validasi tanggal acara: tidak boleh lewat dan kuota belum penuh
     */
    public function validateTanggalAcara($attribute, $params)
    {
        if (!$this->hasErrors()) {
            if (strtotime($this->tanggal_acara) < strtotime(date('Y-m-d'))) {
                $this->addError($attribute, 'Tanggal acara tidak boleh tanggal yang sudah terlewat.');
                return;
            }
            if (TanggalNonaktif::find()->where(['tanggal' => $this->tanggal_acara])->exists()) {
                $this->addError($attribute, 'Tanggal ini dinonaktifkan oleh admin. Silakan pilih tanggal lain.');
                return;
            }
            if (!self::cekKuotaTanggal($this->tanggal_acara, $this->id_pemesanan)) {
                $this->addError($attribute, 'Mohon maaf, kuota pementasan Zora Musik pada tanggal tersebut sudah penuh.');
            }
        }
    }

    /**
     * Memeriksa ketersediaan kuota tanggal pementasan (Maksimal 2 pertunjukan per hari)
     */
    public static function cekKuotaTanggal(string $tanggal, $excludeId = null): bool
    {
        if (TanggalNonaktif::find()->where(['tanggal' => $tanggal])->exists()) {
            return false;
        }

        $query = self::find()
            ->where(['tanggal_acara' => $tanggal])
            ->andWhere(['not in', 'status_pemesanan', [self::STATUS_PEMESANAN_DIBATALKAN]]);

        if ($excludeId) {
            $query->andWhere(['!=', 'id_pemesanan', $excludeId]);
        }

        return $query->count() < 2;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_pemesanan' => 'Id Pemesanan',
            'id_user' => 'Id User',
            'id_paket' => 'Id Paket',
            'tanggal_pemesanan' => 'Tanggal Pemesanan',
            'tanggal_acara' => 'Tanggal Acara',
            'waktu_mulai' => 'Waktu Mulai',
            'durasi_jam' => 'Durasi (Jam)',
            'lokasi_acara' => 'Lokasi Acara',
            'nama_acara' => 'Nama Acara',
            'catatan_acara' => 'Catatan Acara',
            'total_biaya' => 'Total Biaya',
            'jenis_pembayaran_awal' => 'Pembayaran Awal',
            'metode_pembayaran' => 'Metode Pembayaran',
            'batas_pembayaran' => 'Batas Pembayaran',
            'admin_confirmed' => 'Dikonfirmasi Admin',
            'status_pemesanan' => 'Status Pemesanan',
            'rating' => 'Rating',
            'ulasan' => 'Ulasan',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Paket]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPaket()
    {
        return $this->hasOne(Paket::class, ['id_paket' => 'id_paket']);
    }

    /**
     * Gets query for [[Pembayarans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPembayarans()
    {
        return $this->hasMany(Pembayaran::class, ['id_pemesanan' => 'id_pemesanan']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id_user' => 'id_user']);
    }


    /**
     * column status_pemesanan ENUM value labels
     * @return string[]
     */
    public static function optsStatusPemesanan()
    {
        return [
            self::STATUS_PEMESANAN_MENUNGGU_DP => 'menunggu_dp',
            self::STATUS_PEMESANAN_DP_DITERIMA => 'dp_diterima',
            self::STATUS_PEMESANAN_MENUNGGU_PELUNASAN => 'menunggu_pelunasan',
            self::STATUS_PEMESANAN_LUNAS => 'lunas',
            self::STATUS_PEMESANAN_SELESAI => 'selesai',
            self::STATUS_PEMESANAN_DIBATALKAN => 'dibatalkan',
        ];
    }

    /**
     * @return string
     */
    public function displayStatusPemesanan()
    {
        return self::optsStatusPemesanan()[$this->status_pemesanan];
    }

    /**
     * @return bool
     */
    public function isStatusPemesananMenunggudp()
    {
        return $this->status_pemesanan === self::STATUS_PEMESANAN_MENUNGGU_DP;
    }

    public function setStatusPemesananToMenunggudp()
    {
        $this->status_pemesanan = self::STATUS_PEMESANAN_MENUNGGU_DP;
    }

    /**
     * @return bool
     */
    public function isStatusPemesananDpditerima()
    {
        return $this->status_pemesanan === self::STATUS_PEMESANAN_DP_DITERIMA;
    }

    public function setStatusPemesananToDpditerima()
    {
        $this->status_pemesanan = self::STATUS_PEMESANAN_DP_DITERIMA;
    }

    /**
     * @return bool
     */
    public function isStatusPemesananMenunggupelunasan()
    {
        return $this->status_pemesanan === self::STATUS_PEMESANAN_MENUNGGU_PELUNASAN;
    }

    public function setStatusPemesananToMenunggupelunasan()
    {
        $this->status_pemesanan = self::STATUS_PEMESANAN_MENUNGGU_PELUNASAN;
    }

    /**
     * @return bool
     */
    public function isStatusPemesananLunas()
    {
        return $this->status_pemesanan === self::STATUS_PEMESANAN_LUNAS;
    }

    public function setStatusPemesananToLunas()
    {
        $this->status_pemesanan = self::STATUS_PEMESANAN_LUNAS;
    }

    /**
     * @return bool
     */
    public function isStatusPemesananSelesai()
    {
        return $this->status_pemesanan === self::STATUS_PEMESANAN_SELESAI;
    }

    public function setStatusPemesananToSelesai()
    {
        $this->status_pemesanan = self::STATUS_PEMESANAN_SELESAI;
    }

    /**
     * @return bool
     */
    public function isStatusPemesananDibatalkan()
    {
        return $this->status_pemesanan === self::STATUS_PEMESANAN_DIBATALKAN;
    }

    public function setStatusPemesananToDibatalkan()
    {
        $this->status_pemesanan = self::STATUS_PEMESANAN_DIBATALKAN;
    }

    public static function cancelExpiredPaymentOrders(?string $now = null): int
    {
        $now ??= date('Y-m-d H:i:s');
        $expiredIds = self::find()
            ->select('id_pemesanan')
            ->where(['status_pemesanan' => self::STATUS_PEMESANAN_MENUNGGU_DP])
            ->andWhere(['not', ['batas_pembayaran' => null]])
            ->andWhere(['<=', 'batas_pembayaran', $now])
            ->column();

        $cancelledCount = 0;
        foreach ($expiredIds as $id) {
            $cancelled = Yii::$app->db->transaction(function () use ($id, $now): bool {
                $order = self::findOne(['id_pemesanan' => $id]);

                if (
                    $order === null
                    || $order->status_pemesanan !== self::STATUS_PEMESANAN_MENUNGGU_DP
                    || $order->batas_pembayaran === null
                    || $order->batas_pembayaran > $now
                ) {
                    return false;
                }

                $paymentSubmitted = Pembayaran::find()
                    ->where(['id_pemesanan' => $order->id_pemesanan])
                    ->andWhere(['status_verifikasi' => [
                        Pembayaran::STATUS_VERIFIKASI_MENUNGGU_VERIFIKASI,
                        Pembayaran::STATUS_VERIFIKASI_DITERIMA,
                    ]])
                    ->exists();
                if ($paymentSubmitted) {
                    return false;
                }

                $order->status_pemesanan = self::STATUS_PEMESANAN_DIBATALKAN;
                if (!$order->save(false, ['status_pemesanan'])) {
                    throw new \RuntimeException('Pesanan kedaluwarsa gagal dibatalkan.');
                }

                return true;
            });

            if ($cancelled) {
                $cancelledCount++;
            }
        }

        return $cancelledCount;
    }

    /**
     * Mengirim email notifikasi secara aman tanpa mengganggu alur utama aplikasi.
     */
    public static function sendNotificationEmail(?string $toEmail, string $subject, string $body): bool
    {
        if (empty($toEmail) || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        try {
            $senderEmail = !empty(Yii::$app->params['smtpUser'])
                ? trim((string)Yii::$app->params['smtpUser'])
                : (Yii::$app->params['senderEmail'] ?? 'noreply@zoramusik.local');
            $senderName = Yii::$app->params['senderName'] ?? 'Zora Musik';
            return Yii::$app->mailer->compose()
                ->setTo($toEmail)
                ->setFrom([$senderEmail => $senderName])
                ->setSubject($subject)
                ->setTextBody($body)
                ->send();
        } catch (\Throwable $e) {
            Yii::warning('Gagal mengirim notifikasi email: ' . $e->getMessage(), __METHOD__);
            return false;
        }
    }
}
