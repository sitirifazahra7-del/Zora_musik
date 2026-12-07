<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\models\Pemesanan;
use app\models\Pembayaran;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

/**
 * PembayaranController mengelola upload bukti transfer & verifikasi pembayaran
 */
class PembayaranController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'upload' => ['POST'],
                    'verifikasi' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Upload bukti transfer (DP atau Pelunasan)
     */
    public function actionUpload(int $id_pemesanan)
    {
        $user = Yii::$app->user->identity;
        $pemesanan = $this->findPemesanan($id_pemesanan);

        // Hanya pemesan yang boleh upload
        if (!$user->isAdmin() && $pemesanan->id_user !== $user->id_user) {
            throw new ForbiddenHttpException('Anda tidak berhak mengakses pesanan ini.');
        }
        Pemesanan::cancelExpiredPaymentOrders();
        $pemesanan = $this->findPemesanan($id_pemesanan);
        if (!$pemesanan->admin_confirmed) {
            Yii::$app->session->setFlash('info', 'Tunggu konfirmasi admin sebelum mengunggah pembayaran.');
            return $this->redirect(['/pemesanan/view', 'id' => $id_pemesanan]);
        }
        if (
            $pemesanan->status_pemesanan === Pemesanan::STATUS_PEMESANAN_DIBATALKAN
            || (
                $pemesanan->status_pemesanan === Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP
                && $pemesanan->batas_pembayaran !== null
                && $pemesanan->batas_pembayaran <= date('Y-m-d H:i:s')
            )
        ) {
            Yii::$app->session->setFlash('error', 'Batas pembayaran satu jam telah berakhir. Pesanan ini sudah tidak dapat dibayar.');
            return $this->redirect(['/pemesanan/view', 'id' => $id_pemesanan]);
        }

        // Tentukan jenis pembayaran berdasarkan status pesanan
        if ($pemesanan->status_pemesanan === Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP) {
            $jenisPembayaran = $pemesanan->jenis_pembayaran_awal === 'Lunas'
                ? Pembayaran::JENIS_PEMBAYARAN_PELUNASAN
                : Pembayaran::JENIS_PEMBAYARAN_DP;
        } elseif ($pemesanan->status_pemesanan === Pemesanan::STATUS_PEMESANAN_MENUNGGU_PELUNASAN) {
            $jenisPembayaran = Pembayaran::JENIS_PEMBAYARAN_PELUNASAN;
        } else {
            Yii::$app->session->setFlash('error', 'Status pemesanan tidak memungkinkan upload pembayaran saat ini.');
            return $this->redirect(['/pemesanan/view', 'id' => $id_pemesanan]);
        }

        $model = new Pembayaran();
        $model->id_pemesanan = $id_pemesanan;
        $model->jenis_pembayaran = $jenisPembayaran;

        if (Yii::$app->request->isPost) {
            $uploadedFile = UploadedFile::getInstance($model, 'bukti_transfer');

            if (!$uploadedFile) {
                Yii::$app->session->setFlash('error', 'File bukti transfer wajib diunggah.');
                return $this->redirect(['/pemesanan/view', 'id' => $id_pemesanan]);
            }

            // Validate file type
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
            if (!in_array(strtolower($uploadedFile->extension), $allowedExtensions)) {
                Yii::$app->session->setFlash('error', 'Format file tidak didukung. Gunakan JPG, PNG, atau PDF.');
                return $this->redirect(['/pemesanan/view', 'id' => $id_pemesanan]);
            }

            // Max 5MB
            if ($uploadedFile->size > 5 * 1024 * 1024) {
                Yii::$app->session->setFlash('error', 'Ukuran file maksimal 5 MB.');
                return $this->redirect(['/pemesanan/view', 'id' => $id_pemesanan]);
            }

            // Save file
            $uploadDir = Yii::getAlias('@webroot/uploads/bukti_transfer/');
            $fileName = 'bukti_' . $jenisPembayaran . '_' . $id_pemesanan . '_' . time() . '.' . $uploadedFile->extension;

            if ($uploadedFile->saveAs($uploadDir . $fileName)) {
                $totalBiaya = (float)$pemesanan->total_biaya;
                $jumlahBayar = $pemesanan->status_pemesanan === Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP
                    && $pemesanan->jenis_pembayaran_awal === 'Lunas'
                        ? $totalBiaya
                        : $totalBiaya * 0.5;

                $model->bukti_transfer = $fileName;
                $model->jumlah_bayar = $jumlahBayar;
                $model->tanggal_bayar = date('Y-m-d H:i:s');
                $model->status_verifikasi = Pembayaran::STATUS_VERIFIKASI_MENUNGGU_VERIFIKASI;

                $savedPath = $uploadDir . $fileName;
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    $lockedOrder = Pemesanan::findOne(['id_pemesanan' => $id_pemesanan]);
                    if (
                        $lockedOrder === null
                        || $lockedOrder->status_pemesanan === Pemesanan::STATUS_PEMESANAN_DIBATALKAN
                        || (
                            $lockedOrder->status_pemesanan === Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP
                            && $lockedOrder->batas_pembayaran !== null
                            && $lockedOrder->batas_pembayaran <= date('Y-m-d H:i:s')
                        )
                    ) {
                        $transaction->rollBack();
                        $this->removeUploadedFile($savedPath);
                        Yii::$app->session->setFlash(
                            'error',
                            'Batas pembayaran telah berakhir atau pesanan tidak lagi tersedia. Bukti tidak dapat diterima.',
                        );
                    } elseif ($model->save()) {
                        $transaction->commit();
                        Yii::$app->session->setFlash(
                            'success',
                            'Bukti pembayaran berhasil diunggah dan menunggu verifikasi admin.',
                        );
                    } else {
                        $transaction->rollBack();
                        $this->removeUploadedFile($savedPath);
                        Yii::$app->session->setFlash('error', 'Gagal menyimpan data pembayaran. Silakan coba lagi.');
                    }
                } catch (\Throwable $error) {
                    if ($transaction->isActive) {
                        $transaction->rollBack();
                    }
                    $this->removeUploadedFile($savedPath);
                    throw $error;
                }
            } else {
                Yii::$app->session->setFlash('error', 'Gagal mengupload file. Silakan coba lagi.');
            }
        }

        return $this->redirect(['/pemesanan/view', 'id' => $id_pemesanan]);
    }

    /**
     * Admin: Verifikasi pembayaran (terima atau tolak)
     */
    public function actionVerifikasi(int $id_pembayaran)
    {
        $user = Yii::$app->user->identity;

        if (!$user->isAdmin()) {
            throw new ForbiddenHttpException('Hanya admin yang dapat memverifikasi pembayaran.');
        }

        Pemesanan::cancelExpiredPaymentOrders();
        $pembayaran = $this->findPembayaran($id_pembayaran);
        $pemesanan = $pembayaran->pemesanan;
        if ($pemesanan->status_pemesanan === Pemesanan::STATUS_PEMESANAN_DIBATALKAN) {
            throw new \yii\web\BadRequestHttpException('Pembayaran pada pesanan yang dibatalkan tidak dapat diverifikasi.');
        }
        $aksi = Yii::$app->request->post('aksi');
        $catatan = Yii::$app->request->post('catatan_admin', '');

        if ($aksi === 'terima') {
            $pembayaran->status_verifikasi = Pembayaran::STATUS_VERIFIKASI_DITERIMA;
            $pembayaran->catatan_admin = $catatan;
            $pembayaran->tanggal_verifikasi = date('Y-m-d H:i:s');
            $pembayaran->save(false);

            // Update status pemesanan
            if ($pembayaran->jenis_pembayaran === Pembayaran::JENIS_PEMBAYARAN_DP) {
                $pemesanan->status_pemesanan = Pemesanan::STATUS_PEMESANAN_MENUNGGU_PELUNASAN;
            } elseif ($pembayaran->jenis_pembayaran === Pembayaran::JENIS_PEMBAYARAN_PELUNASAN) {
                $pemesanan->status_pemesanan = Pemesanan::STATUS_PEMESANAN_LUNAS;
            }
            $pemesanan->save(false);

            Yii::$app->session->setFlash('success', 'Pembayaran berhasil diverifikasi dan diterima.');
            Pemesanan::sendNotificationEmail(
                $pemesanan->user?->email,
                'Pembayaran Diterima — Pesanan #' . str_pad((string)$pemesanan->id_pemesanan, 4, '0', STR_PAD_LEFT),
                "Halo " . ($pemesanan->user?->nama ?? 'Pelanggan') . ",\n\n"
                . "Pembayaran " . $pembayaran->jenis_pembayaran . " untuk pesanan #"
                . str_pad((string)$pemesanan->id_pemesanan, 4, '0', STR_PAD_LEFT)
                . " telah diverifikasi dan DITERIMA.\n"
                . "Status pesanan saat ini: " . strtoupper(str_replace('_', ' ', $pemesanan->status_pemesanan)) . ".\n"
                . ($catatan !== '' ? "Catatan Admin: {$catatan}\n" : '')
                . "\nTerima kasih telah memilih Zora Musik."
            );

        } elseif ($aksi === 'tolak') {
            $pembayaran->status_verifikasi = Pembayaran::STATUS_VERIFIKASI_DITOLAK;
            $pembayaran->catatan_admin = $catatan;
            $pembayaran->tanggal_verifikasi = date('Y-m-d H:i:s');
            $pembayaran->save(false);

            Yii::$app->session->setFlash('warning', 'Pembayaran ditolak. Pelanggan perlu mengunggah ulang.');
            Pemesanan::sendNotificationEmail(
                $pemesanan->user?->email,
                'Pembayaran Ditolak — Pesanan #' . str_pad((string)$pemesanan->id_pemesanan, 4, '0', STR_PAD_LEFT),
                "Halo " . ($pemesanan->user?->nama ?? 'Pelanggan') . ",\n\n"
                . "Mohon maaf, bukti pembayaran " . $pembayaran->jenis_pembayaran . " untuk pesanan #"
                . str_pad((string)$pemesanan->id_pemesanan, 4, '0', STR_PAD_LEFT)
                . " DITOLAK oleh admin.\n"
                . ($catatan !== '' ? "Alasan/Catatan Admin: {$catatan}\n" : '')
                . "Silakan unggah ulang bukti pembayaran yang valid melalui detail pesanan Anda."
            );
        }

        return $this->redirect(['/pemesanan/view', 'id' => $pemesanan->id_pemesanan]);
    }

    /**
     * Admin: Tandai pemesanan sebagai selesai
     */
    public function actionSelesai(int $id_pemesanan)
    {
        $user = Yii::$app->user->identity;
        if (!$user->isAdmin()) {
            throw new ForbiddenHttpException('Hanya admin yang dapat menandai pesanan selesai.');
        }

        $pemesanan = $this->findPemesanan($id_pemesanan);
        if ($pemesanan->status_pemesanan === Pemesanan::STATUS_PEMESANAN_DIBATALKAN) {
            throw new \yii\web\BadRequestHttpException('Pesanan yang dibatalkan tidak dapat ditandai selesai.');
        }
        $pemesanan->status_pemesanan = Pemesanan::STATUS_PEMESANAN_SELESAI;
        if (!$pemesanan->save(false, ['status_pemesanan'])) {
            throw new \RuntimeException('Status pesanan gagal diperbarui.');
        }

        Yii::$app->session->setFlash('success', 'Pesanan #' . $id_pemesanan . ' telah ditandai sebagai Selesai.');
        return $this->redirect(['/pemesanan/view', 'id' => $id_pemesanan]);
    }

    /**
     * Tampilkan file bukti transfer secara inline (untuk Admin atau pemilik pesanan)
     */
    public function actionBukti(?int $id_pembayaran = null, ?int $id = null): \yii\web\Response
    {
        $idPembayaran = (int)($id_pembayaran ?? $id ?? Yii::$app->request->get('id_pembayaran') ?? Yii::$app->request->get('id') ?? 0);
        if ($idPembayaran <= 0) {
            throw new NotFoundHttpException('Parameter bukti pembayaran tidak valid.');
        }

        $user = Yii::$app->user->identity;
        $pembayaran = $this->findPembayaran($idPembayaran);
        $pemesanan = $pembayaran->pemesanan;

        if (!$user || (!$user->isAdmin() && (!$pemesanan || $pemesanan->id_user !== $user->id_user))) {
            throw new ForbiddenHttpException('Anda tidak berhak melihat bukti pembayaran ini.');
        }

        $rawPath = trim((string)$pembayaran->bukti_transfer);
        $fileName = basename($rawPath);
        if ($fileName === '') {
            throw new NotFoundHttpException('File bukti pembayaran belum tersedia.');
        }

        $relativePath = ltrim(str_replace('\\', '/', $rawPath), '/');
        $candidates = [
            Yii::getAlias('@webroot/uploads/bukti_transfer/' . $fileName),
            Yii::getAlias('@app/web/uploads/bukti_transfer/' . $fileName),
            Yii::getAlias('@webroot/uploads/' . $fileName),
            Yii::getAlias('@app/web/uploads/' . $fileName),
        ];
        if ($relativePath !== '' && $relativePath !== $fileName) {
            $candidates[] = Yii::getAlias('@webroot/' . $relativePath);
            $candidates[] = Yii::getAlias('@app/web/' . $relativePath);
        }

        $foundPath = null;
        foreach ($candidates as $path) {
            if (is_file($path)) {
                $foundPath = $path;
                break;
            }
        }

        if ($foundPath === null) {
            $uploadDir = Yii::getAlias('@webroot/uploads/bukti_transfer');
            if (is_dir($uploadDir)) {
                foreach (scandir($uploadDir) ?: [] as $entry) {
                    if ($entry !== '.' && $entry !== '..' && strcasecmp($entry, $fileName) === 0) {
                        $candidate = $uploadDir . DIRECTORY_SEPARATOR . $entry;
                        if (is_file($candidate)) {
                            $foundPath = $candidate;
                            break;
                        }
                    }
                }
            }
        }

        if ($foundPath !== null) {
            $mimeType = \yii\helpers\FileHelper::getMimeTypeByExtension($foundPath) ?: 'application/octet-stream';
            return Yii::$app->response->sendFile($foundPath, $fileName, [
                'inline' => true,
                'mimeType' => $mimeType,
            ]);
        }

        throw new NotFoundHttpException('File bukti pembayaran tidak ditemukan di server.');
    }

    protected function findPemesanan(int $id): Pemesanan
    {
        if (($model = Pemesanan::findOne(['id_pemesanan' => $id])) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Data pemesanan tidak ditemukan.');
    }

    protected function findPembayaran(int $id): Pembayaran
    {
        if (($model = Pembayaran::findOne(['id_pembayaran' => $id])) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Data pembayaran tidak ditemukan.');
    }

    private function removeUploadedFile(string $path): void
    {
        if (is_file($path) && !unlink($path)) {
            Yii::error('Bukti pembayaran sementara gagal dihapus: ' . $path, __METHOD__);
        }
    }
}
