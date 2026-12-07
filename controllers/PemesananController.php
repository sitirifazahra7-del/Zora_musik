<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\models\Pemesanan;
use app\models\Paket;
use app\models\Pembayaran;
use app\models\TanggalNonaktif;
use yii\db\Expression;
use yii\web\Controller;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

/**
 * PemesananController mengelola alur booking pementasan musik Zora Musik
 */
class PemesananController extends Controller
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
                        'roles' => ['@'], // Wajib login untuk memesan atau melihat pesanan
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'confirm' => ['POST'],
                    'cancel' => ['POST'],
                    'reschedule' => ['POST'],
                    'delete' => ['POST'],
                    'manage-dates' => ['GET', 'POST'],
                    'delete-closed-date' => ['POST'],
                    'rate' => ['POST'],
                    'export-csv' => ['GET'],
                    'export-pdf' => ['GET'],
                ],
            ],
        ];
    }

    /**
     * Menampilkan daftar pesanan (Pesanan Saya untuk Pelanggan / Semua untuk Admin)
     */
    public function actionIndex(): string
    {
        Pemesanan::cancelExpiredPaymentOrders();
        self::completePastOrders();
        $user = Yii::$app->user->identity;
        $this->view->params['hideSiteChrome'] = true;
        $this->view->params['dashboardLayout'] = true;

        $query = Pemesanan::find()->orderBy(['created_at' => SORT_DESC]);

        // Jika bukan admin, hanya tampilkan pesanan milik pelanggan yang sedang login
        if (!$user->isAdmin()) {
            $query->where(['id_user' => $user->id_user]);
        }
        $statusFilter = Yii::$app->request->get('status', '');
        $statusConditions = self::statusFilterConditions();
        if (is_string($statusFilter) && isset($statusConditions[$statusFilter])) {
            $query->andWhere($statusConditions[$statusFilter]);
        } else {
            $statusFilter = '';
        }

        $pemesananList = $query->all();
        $pendingOrders = $user->isAdmin()
            ? (int)Pemesanan::find()
                ->where(['or',
                    ['admin_confirmed' => false],
                    ['status_pemesanan' => [
                        Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP,
                        Pemesanan::STATUS_PEMESANAN_MENUNGGU_PELUNASAN,
                    ]],
                ])
                ->count()
            : 0;

        return $this->render('index', [
            'pemesananList' => $pemesananList,
            'isAdmin' => $user->isAdmin(),
            'statusFilter' => $statusFilter,
            'pendingOrders' => $pendingOrders,
        ]);
    }

    /**
     * Returns the reservation count for each date in a calendar month.
     *
     * @return \stdClass
     */
    public function actionCalendarAvailability(?int $year = null, ?int $month = null): \stdClass
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if ($year === null || $month === null || $year < 2000 || $year > 2100 || $month < 1 || $month > 12) {
            throw new BadRequestHttpException('Bulan kalender tidak valid.');
        }

        Pemesanan::cancelExpiredPaymentOrders();
        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = date('Y-m-t', strtotime($startDate));
        $counts = Pemesanan::find()
            ->select([
                'tanggal_acara',
                'booking_count' => new Expression('COUNT(*)'),
            ])
            ->where(['between', 'tanggal_acara', $startDate, $endDate])
            ->andWhere(['<>', 'status_pemesanan', Pemesanan::STATUS_PEMESANAN_DIBATALKAN])
            ->groupBy(['tanggal_acara'])
            ->asArray()
            ->all();

        $bookingsByDate = [];
        foreach ($counts as $count) {
            $bookingsByDate[$count['tanggal_acara']] = (int)$count['booking_count'];
        }
        $closedDates = TanggalNonaktif::find()
            ->select('tanggal')
            ->where(['between', 'tanggal', $startDate, $endDate])
            ->column();
        foreach ($closedDates as $closedDate) {
            $bookingsByDate[$closedDate] = 2;
        }

        return (object)$bookingsByDate;
    }

    /**
     * Form Pemesanan Paket Musik Baru
     *
     * @param int|null $id_paket ID paket terpilih
     * @return string|\yii\web\Response
     */
    public function actionCreate(?int $id_paket = null)
    {
        Pemesanan::cancelExpiredPaymentOrders();
        $model = new Pemesanan();
        /** @var \app\models\User $user */
        $user = Yii::$app->user->identity;
        if ($user->isAdmin()) {
            throw new \yii\web\ForbiddenHttpException('Akun admin tidak dapat membuat pesanan pelanggan.');
        }

        // Set default paket jika ada dari halaman detail
        if ($id_paket) {
            $model->id_paket = $id_paket;
        }

        $model->id_user = $user->id_user;
        $daftarPaket = Paket::find()->where(['is_active' => true])->all();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $paket = Paket::findOne([
                    'id_paket' => $model->id_paket,
                    'is_active' => true,
                ]);
                if ($paket) {
                    $model->total_biaya = (float)$paket->harga;
                    $model->id_user = $user->id_user;
                    $model->status_pemesanan = Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP;
                    $model->admin_confirmed = true;
                    $model->rating = null;
                    $model->ulasan = null;
                    $model->batas_pembayaran = date('Y-m-d H:i:s', time() + 3600);

                    if ($model->save()) {
                        Yii::$app->session->setFlash(
                            'success',
                            'Pesanan otomatis diterima karena slot masih tersedia. Selesaikan pembayaran dan unggah bukti dalam 1 jam melalui detail pesanan.',
                        );
                        return $this->redirect(['submitted', 'id' => $model->id_pemesanan]);
                    }
                } else {
                    $model->addError('id_paket', 'Paket ini sudah tidak tersedia. Silakan pilih paket lain.');
                }

                $errors = $model->getFirstErrors();
                $firstError = $errors ? reset($errors) : null;
                Yii::$app->session->setFlash(
                    'error',
                    $firstError
                        ? 'Pesanan belum berhasil dikirim: ' . $firstError
                        : 'Pesanan belum berhasil dikirim. Periksa kembali data yang kamu isi.',
                );
            }
        }

        $stepByAttribute = [
            'id_paket' => 0,
            'tanggal_acara' => 1,
            'waktu_mulai' => 1,
            'durasi_jam' => 1,
            'lokasi_acara' => 1,
            'nama_acara' => 2,
            'catatan_acara' => 2,
            'jenis_pembayaran_awal' => 3,
            'metode_pembayaran' => 3,
        ];
        $initialStep = 0;
        foreach (array_keys($model->getErrors()) as $attribute) {
            if (isset($stepByAttribute[$attribute])) {
                $initialStep = $stepByAttribute[$attribute];
                break;
            }
        }

        return $this->render('create', [
            'model' => $model,
            'daftarPaket' => $daftarPaket,
            'user' => $user,
            'initialStep' => $initialStep,
        ]);
    }

    public function actionSubmitted(int $id): string|\yii\web\Response
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;

        if (!$user->isAdmin() && $model->id_user !== $user->id_user) {
            throw new \yii\web\ForbiddenHttpException('Anda tidak berhak mengakses pesanan ini.');
        }
        if ($model->admin_confirmed) {
            return $this->redirect(['view', 'id' => $model->id_pemesanan]);
        }

        return $this->render('submitted', [
            'model' => $model,
        ]);
    }

    /**
     * Menampilkan rincian status pemesanan & instruksi pembayaran
     */
    public function actionView(int $id): string
    {
        Pemesanan::cancelExpiredPaymentOrders();
        self::completePastOrders();
        $this->view->params['hideFlashAlerts'] = true;
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;

        // Cegah pelanggan lain melihat pesanan orang lain
        if (!$user->isAdmin() && $model->id_user !== $user->id_user) {
            throw new \yii\web\ForbiddenHttpException('Anda tidak berhak mengakses pesanan ini.');
        }

        return $this->render('view', [
            'model' => $model,
            'isAdmin' => $user->isAdmin(),
        ]);
    }

    public function actionManageDates(): string|Response
    {
        /** @var \app\models\User $user */
        $user = Yii::$app->user->identity;
        if (!$user->isAdmin()) {
            throw new \yii\web\ForbiddenHttpException('Hanya admin yang dapat mengelola jadwal.');
        }

        $this->view->params['hideSiteChrome'] = true;
        $dateModel = new TanggalNonaktif();
        if ($dateModel->load(Yii::$app->request->post())) {
            if ($dateModel->save()) {
                Yii::$app->session->setFlash('success', 'Tanggal berhasil dinonaktifkan.');
                return $this->redirect(['manage-dates']);
            }
            Yii::$app->session->setFlash('error', 'Tanggal tidak dapat dinonaktifkan. Pastikan tanggal benar dan belum terdaftar.');
        }

        return $this->render('manage-dates', [
            'dateModel' => $dateModel,
            'closedDates' => TanggalNonaktif::find()->orderBy(['tanggal' => SORT_ASC])->all(),
        ]);
    }

    public function actionDeleteClosedDate(string $tanggal): Response
    {
        /** @var \app\models\User $user */
        $user = Yii::$app->user->identity;
        if (!$user->isAdmin()) {
            throw new \yii\web\ForbiddenHttpException('Hanya admin yang dapat mengelola jadwal.');
        }

        $closedDate = TanggalNonaktif::findOne(['tanggal' => $tanggal]);
        if ($closedDate === null) {
            throw new NotFoundHttpException('Tanggal nonaktif tidak ditemukan.');
        }
        if ($closedDate->delete() === false) {
            throw new \RuntimeException('Tanggal gagal diaktifkan kembali.');
        }

        Yii::$app->session->setFlash('success', 'Tanggal berhasil diaktifkan kembali.');
        return $this->redirect(['manage-dates']);
    }

    public function actionRate(int $id): Response
    {
        /** @var \app\models\User $user */
        $user = Yii::$app->user->identity;
        if ($user->isAdmin()) {
            throw new \yii\web\ForbiddenHttpException('Rating hanya dapat diberikan oleh pelanggan.');
        }

        self::completePastOrders();
        $model = $this->findModel($id);
        if ($model->id_user !== $user->id_user) {
            throw new \yii\web\ForbiddenHttpException('Anda tidak berhak memberi rating untuk pesanan ini.');
        }
        if ($model->status_pemesanan !== Pemesanan::STATUS_PEMESANAN_SELESAI || $model->rating !== null) {
            throw new BadRequestHttpException('Rating hanya dapat diberikan satu kali setelah pesanan selesai.');
        }

        $rating = Yii::$app->request->post('rating');
        $comment = Yii::$app->request->post('ulasan', '');
        if (
            !is_string($rating)
            || !ctype_digit((string)$rating)
            || (int)$rating < 1
            || (int)$rating > 5
            || !is_string($comment)
            || mb_strlen($comment) > 2000
        ) {
            throw new BadRequestHttpException('Rating atau komentar tidak valid.');
        }

        $model->rating = (int)$rating;
        $comment = trim($comment);
        $model->ulasan = $comment !== '' ? $comment : null;
        if (!$model->save(false, ['rating', 'ulasan'])) {
            throw new \RuntimeException('Rating gagal disimpan.');
        }

        Yii::$app->session->setFlash('success', 'Terima kasih atas rating dan ulasan Anda.');
        return $this->redirect(['view', 'id' => $model->id_pemesanan]);
    }

    public function actionExportCsv(): Response
    {
        /** @var \app\models\User $user */
        $user = Yii::$app->user->identity;
        if (!$user->isAdmin()) {
            throw new \yii\web\ForbiddenHttpException('Laporan hanya dapat diekspor oleh admin.');
        }

        Pemesanan::cancelExpiredPaymentOrders();
        self::completePastOrders();
        $status = Yii::$app->request->get('status', '');
        $startDate = trim((string)Yii::$app->request->get('start_date', ''));
        $endDate = trim((string)Yii::$app->request->get('end_date', ''));
        $conditions = self::statusFilterConditions();
        $query = Pemesanan::find()->with(['user', 'paket'])->orderBy(['tanggal_acara' => SORT_ASC]);
        if (is_string($status) && isset($conditions[$status])) {
            $query->andWhere($conditions[$status]);
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
            $query->andWhere(['>=', 'tanggal_acara', $startDate]);
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
            $query->andWhere(['<=', 'tanggal_acara', $endDate]);
        }

        $stream = fopen('php://temp', 'r+');
        if ($stream === false) {
            throw new \RuntimeException('File sementara laporan tidak dapat dibuat.');
        }
        fputcsv($stream, ['ID Pesanan', 'Pelanggan', 'Paket', 'Tanggal Acara', 'Lokasi', 'Total', 'Status', 'Rating'], ',', '"', '\\');
        foreach ($query->each() as $order) {
            fputcsv($stream, [
                $order->id_pemesanan,
                self::csvSafe((string)$order->user->nama),
                self::csvSafe((string)$order->paket->nama_paket),
                $order->tanggal_acara,
                self::csvSafe((string)$order->lokasi_acara),
                $order->total_biaya,
                $order->status_pemesanan,
                $order->rating ?? '',
            ], ',', '"', '\\');
        }
        rewind($stream);
        $csv = "\xEF\xBB\xBF" . stream_get_contents($stream);
        fclose($stream);

        return Yii::$app->response->sendContentAsFile(
            $csv,
            'laporan-pemesanan-' . date('Y-m-d') . '.csv',
            ['mimeType' => 'text/csv; charset=UTF-8'],
        );
    }

    public function actionExportPdf(): string
    {
        /** @var \app\models\User $user */
        $user = Yii::$app->user->identity;
        if (!$user->isAdmin()) {
            throw new \yii\web\ForbiddenHttpException('Laporan hanya dapat diekspor oleh admin.');
        }

        Pemesanan::cancelExpiredPaymentOrders();
        self::completePastOrders();
        $status = Yii::$app->request->get('status', '');
        $startDate = trim((string)Yii::$app->request->get('start_date', ''));
        $endDate = trim((string)Yii::$app->request->get('end_date', ''));
        $conditions = self::statusFilterConditions();
        $query = Pemesanan::find()->with(['user', 'paket'])->orderBy(['tanggal_acara' => SORT_ASC]);
        $activeStatus = '';
        if (is_string($status) && isset($conditions[$status])) {
            $query->andWhere($conditions[$status]);
            $activeStatus = $status;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
            $query->andWhere(['>=', 'tanggal_acara', $startDate]);
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
            $query->andWhere(['<=', 'tanggal_acara', $endDate]);
        }

        $orders = $query->all();
        $totalNilai = 0.0;
        foreach ($orders as $order) {
            if ($order->status_pemesanan !== Pemesanan::STATUS_PEMESANAN_DIBATALKAN) {
                $totalNilai += (float)$order->total_biaya;
            }
        }

        $this->view->params['hideSiteChrome'] = true;
        $this->view->params['hideFlashAlerts'] = true;

        return $this->render('export-pdf', [
            'orders' => $orders,
            'statusFilter' => $activeStatus,
            'totalNilai' => $totalNilai,
        ]);
    }

    public function actionConfirm(int $id): Response
    {
        $user = Yii::$app->user->identity;
        if (!$user->isAdmin()) {
            throw new \yii\web\ForbiddenHttpException('Hanya admin yang dapat mengonfirmasi pesanan.');
        }

        $model = $this->findModel($id);
        if ($model->admin_confirmed || $model->status_pemesanan === Pemesanan::STATUS_PEMESANAN_DIBATALKAN) {
            throw new BadRequestHttpException('Pesanan ini tidak menunggu konfirmasi admin.');
        }

        $model->admin_confirmed = true;
        if (!$model->save(false, ['admin_confirmed'])) {
            throw new \RuntimeException('Konfirmasi pesanan gagal disimpan.');
        }

        Yii::$app->session->setFlash(
            'success',
            'Pesanan berhasil dikonfirmasi. Invoice dan pembayaran kini dapat diakses pelanggan.',
        );
        Pemesanan::sendNotificationEmail(
            $model->user?->email,
            'Pesanan Dikonfirmasi — #' . str_pad((string)$model->id_pemesanan, 4, '0', STR_PAD_LEFT),
            "Halo " . ($model->user?->nama ?? 'Pelanggan') . ",\n\n"
            . "Pesanan Anda #" . str_pad((string)$model->id_pemesanan, 4, '0', STR_PAD_LEFT)
            . " telah dikonfirmasi oleh admin. Anda kini dapat mengakses invoice dan mengunggah bukti pembayaran."
        );

        return $this->redirect(['view', 'id' => $model->id_pemesanan]);
    }

    /**
     * Pelanggan: Mengubah jadwal/lokasi acara (Reschedule) sebelum acara selesai/batal.
     */
    public function actionReschedule(int $id): Response
    {
        /** @var \app\models\User $user */
        $user = Yii::$app->user->identity;
        if ($user->isAdmin()) {
            throw new \yii\web\ForbiddenHttpException('Perubahan jadwal hanya dapat diajukan oleh pelanggan.');
        }

        $model = $this->findModel($id);
        if ($model->id_user !== $user->id_user) {
            throw new \yii\web\ForbiddenHttpException('Anda tidak berhak mengubah jadwal pesanan ini.');
        }
        if (in_array($model->status_pemesanan, [
            Pemesanan::STATUS_PEMESANAN_DIBATALKAN,
            Pemesanan::STATUS_PEMESANAN_SELESAI,
        ], true)) {
            throw new BadRequestHttpException('Pesanan yang sudah selesai atau dibatalkan tidak dapat diubah jadwalnya.');
        }

        $tanggalBaru = trim((string)Yii::$app->request->post('tanggal_acara', ''));
        $waktuBaru = substr(trim((string)Yii::$app->request->post('waktu_mulai', '')), 0, 5);
        $durasiBaru = (int)Yii::$app->request->post('durasi_jam', $model->durasi_jam ?? 3);
        $lokasiBaru = trim((string)Yii::$app->request->post('lokasi_acara', ''));

        $model->tanggal_acara = $tanggalBaru;
        $model->waktu_mulai = $waktuBaru;
        $model->durasi_jam = $durasiBaru;
        $model->lokasi_acara = $lokasiBaru;

        if ($model->validate(['tanggal_acara', 'waktu_mulai', 'durasi_jam', 'lokasi_acara']) && $model->save(false, ['tanggal_acara', 'waktu_mulai', 'durasi_jam', 'lokasi_acara'])) {
            Pemesanan::sendNotificationEmail(
                $user->email,
                'Jadwal Acara Diperbarui — Pesanan #' . str_pad((string)$model->id_pemesanan, 4, '0', STR_PAD_LEFT),
                "Halo {$user->nama},\n\n"
                . "Perubahan jadwal untuk pesanan #" . str_pad((string)$model->id_pemesanan, 4, '0', STR_PAD_LEFT) . " berhasil disimpan.\n"
                . "Tanggal Baru: {$model->tanggal_acara}\n"
                . "Waktu Mulai: {$model->waktu_mulai} WIB ({$model->durasi_jam} jam)\n"
                . "Lokasi: {$model->lokasi_acara}\n"
            );
            Yii::$app->session->setFlash('success', 'Jadwal dan lokasi acara berhasil diperbarui.');
        } else {
            $errors = $model->getFirstErrors();
            $firstError = $errors ? reset($errors) : 'Pastikan tanggal masih tersedia dan semua data valid.';
            Yii::$app->session->setFlash('error', 'Gagal mengubah jadwal: ' . $firstError);
        }

        return $this->redirect(['view', 'id' => $model->id_pemesanan]);
    }

    public function actionCancel(int $id): Response
    {
        /** @var \app\models\User $user */
        $user = Yii::$app->user->identity;
        if ($user->isAdmin()) {
            throw new \yii\web\ForbiddenHttpException('Pembatalan pesanan hanya dapat dilakukan oleh pelanggan.');
        }

        $model = $this->findModel($id);
        if ($model->id_user !== $user->id_user) {
            throw new \yii\web\ForbiddenHttpException('Anda tidak berhak membatalkan pesanan ini.');
        }
        if (in_array($model->status_pemesanan, [
            Pemesanan::STATUS_PEMESANAN_DIBATALKAN,
            Pemesanan::STATUS_PEMESANAN_SELESAI,
        ], true)) {
            throw new BadRequestHttpException('Pesanan ini tidak dapat dibatalkan.');
        }

        $paidAmount = Yii::$app->db->transaction(function () use ($model): float {
            $amount = (float)(Pembayaran::find()
                ->where(['id_pemesanan' => $model->id_pemesanan])
                ->andWhere(['status_verifikasi' => Pembayaran::STATUS_VERIFIKASI_DITERIMA])
                ->sum('jumlah_bayar') ?: 0);

            $model->status_pemesanan = Pemesanan::STATUS_PEMESANAN_DIBATALKAN;
            if (!$model->save(false, ['status_pemesanan'])) {
                throw new \RuntimeException('Pembatalan pesanan gagal disimpan.');
            }

            return $amount;
        });

        $refundAmount = $paidAmount * 0.5;
        Yii::$app->session->setFlash(
            'warning',
            $paidAmount > 0
                ? 'Pesanan berhasil dibatalkan. Dari dana terverifikasi Rp '
                    . number_format($paidAmount, 0, ',', '.')
                    . ', maksimal 50% (Rp ' . number_format($refundAmount, 0, ',', '.')
                    . ') dapat dikembalikan. Pengembalian dana perlu diproses oleh admin.'
                : 'Pesanan berhasil dibatalkan. Belum ada pembayaran terverifikasi sehingga tidak ada pengembalian dana.',
        );

        return $this->redirect(['view', 'id' => $model->id_pemesanan]);
    }

    public function actionInvoice(int $id): string
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;

        if (!$user->isAdmin() && $model->id_user !== $user->id_user) {
            throw new \yii\web\ForbiddenHttpException('Anda tidak berhak mengakses invoice ini.');
        }
        if (!$model->admin_confirmed) {
            throw new \yii\web\ForbiddenHttpException('Invoice tersedia setelah pesanan dikonfirmasi admin.');
        }

        return $this->render('invoice', [
            'model' => $model,
        ]);
    }

    /**
     * Mencari model Pemesanan berdasarkan ID
     */
    protected function findModel(int $id): Pemesanan
    {
        if (($model = Pemesanan::findOne(['id_pemesanan' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Data pemesanan tidak ditemukan.');
    }

    private static function statusFilterConditions(): array
    {
        return [
            'lunas' => ['status_pemesanan' => Pemesanan::STATUS_PEMESANAN_LUNAS],
            'belum_lunas' => ['status_pemesanan' => [
                Pemesanan::STATUS_PEMESANAN_DP_DITERIMA,
                Pemesanan::STATUS_PEMESANAN_MENUNGGU_PELUNASAN,
            ]],
            'dp_diterima' => ['status_pemesanan' => Pemesanan::STATUS_PEMESANAN_DP_DITERIMA],
            'menunggu_pelunasan' => ['status_pemesanan' => Pemesanan::STATUS_PEMESANAN_MENUNGGU_PELUNASAN],
            'menunggu_dp' => ['status_pemesanan' => Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP],
            'menunggu_konfirmasi' => ['admin_confirmed' => false],
            'dibatalkan' => ['status_pemesanan' => Pemesanan::STATUS_PEMESANAN_DIBATALKAN],
            'selesai' => ['status_pemesanan' => Pemesanan::STATUS_PEMESANAN_SELESAI],
        ];
    }

    public static function completePastOrders(): void
    {
        Pemesanan::updateAll(
            [
                'status_pemesanan' => Pemesanan::STATUS_PEMESANAN_SELESAI,
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'and',
                ['<', 'tanggal_acara', date('Y-m-d')],
                ['not in', 'status_pemesanan', [
                    Pemesanan::STATUS_PEMESANAN_DIBATALKAN,
                    Pemesanan::STATUS_PEMESANAN_SELESAI,
                ]],
            ],
        );
    }

    private static function csvSafe(string $value): string
    {
        return preg_match('/^[\s]*[=+\-@]/u', $value) === 1 ? "'" . $value : $value;
    }
}
