<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\models\ContactForm;
use app\models\LoginForm;
use app\models\Pemesanan;
use app\models\Paket;
use app\models\RegisterForm;
use app\models\User;
use yii\captcha\CaptchaAction;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\base\Security;
use yii\mail\MailerInterface;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

class SiteController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly MailerInterface $mailer,
        private readonly Security $security,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['dashboard', 'profile', 'logout'],
                'rules' => [
                    [
                        'actions' => ['dashboard', 'profile'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
            'captcha' => [
                'class' => CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
                'transparent' => true,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        PemesananController::completePastOrders();

        $reviewsQuery = Pemesanan::find()
            ->with(['user', 'paket'])
            ->where(['status_pemesanan' => Pemesanan::STATUS_PEMESANAN_SELESAI])
            ->andWhere(['not', ['rating' => null]]);

        $totalReviews = (int)(clone $reviewsQuery)->count();
        $avgRating = $totalReviews > 0 ? round((float)(clone $reviewsQuery)->average('rating'), 1) : 0.0;
        $reviews = (clone $reviewsQuery)
            ->orderBy(['updated_at' => SORT_DESC, 'id_pemesanan' => SORT_DESC])
            ->limit(6)
            ->all();

        return $this->render('index', [
            'reviews' => $reviews,
            'avgRating' => $avgRating,
            'totalReviews' => $totalReviews,
        ]);
    }

    public function actionDashboard(): string
    {
        Pemesanan::cancelExpiredPaymentOrders();
        PemesananController::completePastOrders();
        $this->view->params['hideSiteChrome'] = true;
        $this->view->params['dashboardLayout'] = true;
        $user = Yii::$app->user->identity;
        $isAdmin = $user->isAdmin();

        $ordersQuery = Pemesanan::find();
        if (!$isAdmin) {
            $ordersQuery->where(['id_user' => $user->id_user]);
        }

        $totalOrders = (int)(clone $ordersQuery)->count();
        $pendingOrders = (int)(clone $ordersQuery)
            ->andWhere(['or',
                ['admin_confirmed' => false],
                ['status_pemesanan' => [
                    Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP,
                    Pemesanan::STATUS_PEMESANAN_MENUNGGU_PELUNASAN,
                ]],
            ])
            ->count();
        $upcomingOrders = (int)(clone $ordersQuery)
            ->andWhere(['>=', 'tanggal_acara', date('Y-m-d')])
            ->andWhere(['<>', 'status_pemesanan', Pemesanan::STATUS_PEMESANAN_DIBATALKAN])
            ->count();

        $recentOrders = (clone $ordersQuery)
            ->with(['paket', 'user'])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(6)
            ->all();

        $monthlyChart = [];
        if ($isAdmin) {
            $monthNames = [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
                7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
            ];
            for ($i = 5; $i >= 0; $i--) {
                $ts = strtotime(date('Y-m-01') . " -{$i} months");
                $ym = date('Y-m', $ts);
                $mNum = (int)date('n', $ts);
                $monthlyChart[$ym] = [
                    'label' => $monthNames[$mNum] . ' ' . date('Y', $ts),
                    'count' => 0,
                    'revenue' => 0.0,
                ];
            }
            $sixMonthsStart = date('Y-m-01', strtotime(date('Y-m-01') . ' -5 months'));
            $chartOrders = Pemesanan::find()
                ->select(['tanggal_acara', 'total_biaya'])
                ->where(['>=', 'tanggal_acara', $sixMonthsStart])
                ->andWhere(['<>', 'status_pemesanan', Pemesanan::STATUS_PEMESANAN_DIBATALKAN])
                ->asArray()
                ->all();
            foreach ($chartOrders as $row) {
                $ym = substr((string)$row['tanggal_acara'], 0, 7);
                if (isset($monthlyChart[$ym])) {
                    $monthlyChart[$ym]['count']++;
                    $monthlyChart[$ym]['revenue'] += (float)$row['total_biaya'];
                }
            }
            $monthlyChart = array_values($monthlyChart);
        }

        return $this->render('dashboard', [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'totalOrders' => $totalOrders,
            'pendingOrders' => $pendingOrders,
            'upcomingOrders' => $upcomingOrders,
            'recentOrders' => $recentOrders,
            'packageCount' => $isAdmin ? (int)Paket::find()->where(['is_active' => true])->count() : null,
            'customerCount' => $isAdmin ? (int)User::find()->where(['role' => 'pelanggan'])->count() : null,
            'activeOrderValue' => $isAdmin
                ? (float)(clone $ordersQuery)
                    ->andWhere(['<>', 'status_pemesanan', Pemesanan::STATUS_PEMESANAN_DIBATALKAN])
                    ->sum('total_biaya')
                : null,
            'monthlyChart' => $monthlyChart,
        ]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm($this->security);

        if ($model->load($this->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', ['model' => $model]);
    }

    /**
     * Register action untuk pelanggan baru Zora Musik.
     *
     * @return Response|string
     */
    public function actionRegister(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new RegisterForm();

        if ($model->load($this->request->post()) && $model->register()) {
            Yii::$app->session->setFlash('success', 'Registrasi berhasil! Akun Anda telah terdaftar di Zora Musik. Silakan login.');
            return $this->redirect(['site/login']);
        }

        return $this->render('register', ['model' => $model]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact(): Response|string
    {
        $model = new ContactForm();

        $contact = $model->load($this->request->post()) && $model->contact(
            $this->mailer,
            Yii::$app->params['adminEmail'],
            Yii::$app->params['senderEmail'],
            Yii::$app->params['senderName'],
        );

        if ($contact) {
            Yii::$app->session->setFlash(
                'success',
                'Thank you for contacting us. We will respond to you as soon as possible.',
            );

            return $this->refresh();
        }

        return $this->render('contact', ['model' => $model]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout(): string
    {
        return $this->render('about');
    }

    /**
     * Halaman Edit Profil & Ubah Kata Sandi untuk pengguna login.
     */
    public function actionProfile(): Response|string
    {
        $this->view->params['hideSiteChrome'] = true;
        $this->view->params['dashboardLayout'] = true;

        /** @var User $user */
        $user = Yii::$app->user->identity;
        $isAdmin = $user->isAdmin();

        $pendingOrders = $isAdmin
            ? (int)Pemesanan::find()
                ->where(['or',
                    ['admin_confirmed' => false],
                    ['status_pemesanan' => [
                        Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP,
                        Pemesanan::STATUS_PEMESANAN_MENUNGGU_PELUNASAN,
                    ]],
                ])
                ->count()
            : (int)Pemesanan::find()
                ->where(['id_user' => $user->id_user])
                ->andWhere(['or',
                    ['admin_confirmed' => false],
                    ['status_pemesanan' => [
                        Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP,
                        Pemesanan::STATUS_PEMESANAN_MENUNGGU_PELUNASAN,
                    ]],
                ])
                ->count();

        if ($this->request->isPost) {
            $nama = trim((string)$this->request->post('nama', ''));
            $noTelepon = trim((string)$this->request->post('no_telepon', ''));
            $alamat = trim((string)$this->request->post('alamat', ''));
            $currentPassword = (string)$this->request->post('current_password', '');
            $newPassword = (string)$this->request->post('new_password', '');
            $confirmPassword = (string)$this->request->post('confirm_password', '');

            if ($nama === '' || $noTelepon === '') {
                Yii::$app->session->setFlash('error', 'Nama lengkap dan nomor WhatsApp wajib diisi.');
                return $this->refresh();
            }

            $fieldsToUpdate = ['nama', 'no_telepon', 'alamat'];
            $user->nama = $nama;
            $user->no_telepon = $noTelepon;
            $user->alamat = $alamat !== '' ? $alamat : null;

            if ($newPassword !== '' || $confirmPassword !== '' || $currentPassword !== '') {
                if (!$user->validatePassword($currentPassword)) {
                    Yii::$app->session->setFlash('error', 'Kata sandi saat ini tidak sesuai.');
                    return $this->refresh();
                }
                if (mb_strlen($newPassword) < 6) {
                    Yii::$app->session->setFlash('error', 'Kata sandi baru minimal 6 karakter.');
                    return $this->refresh();
                }
                if ($newPassword !== $confirmPassword) {
                    Yii::$app->session->setFlash('error', 'Konfirmasi kata sandi baru tidak cocok.');
                    return $this->refresh();
                }
                $user->password = $this->security->generatePasswordHash($newPassword);
                $fieldsToUpdate[] = 'password';
            }

            if ($user->save(false, $fieldsToUpdate)) {
                Yii::$app->session->setFlash('success', 'Profil akun berhasil diperbarui.');
                return $this->refresh();
            }
            Yii::$app->session->setFlash('error', 'Gagal menyimpan perubahan profil.');
        }

        return $this->render('profile', [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'pendingOrders' => $pendingOrders,
        ]);
    }

    /**
     * Permintaan reset kata sandi melalui email.
     */
    public function actionForgotPassword(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        if ($this->request->isPost) {
            $email = trim((string)$this->request->post('email', ''));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                Yii::$app->session->setFlash('error', 'Masukkan alamat email yang valid.');
                return $this->refresh();
            }

            $user = User::findByEmail($email);
            if ($user !== null) {
                $payload = json_encode([
                    'id' => (int)$user->id_user,
                    'exp' => time() + 3600,
                ]);
                $token = $this->security->hashData((string)$payload, Yii::$app->request->cookieValidationKey);
                $resetUrl = \yii\helpers\Url::to(['/site/reset-password', 'token' => $token], true);

                $fromEmail = !empty(Yii::$app->params['smtpUser'])
                    ? trim((string)Yii::$app->params['smtpUser'])
                    : Yii::$app->params['senderEmail'];
                try {
                    $this->mailer->compose()
                        ->setTo($user->email)
                        ->setFrom([$fromEmail => Yii::$app->params['senderName']])
                        ->setSubject('Reset Kata Sandi — Zora Musik')
                        ->setTextBody(
                            "Halo {$user->nama},\n\n"
                            . "Kami menerima permintaan untuk mengatur ulang kata sandi akun Zora Musik Anda.\n"
                            . "Silakan buka tautan berikut (berlaku 1 jam):\n{$resetUrl}\n\n"
                            . "Abaikan email ini jika Anda tidak merasa meminta reset kata sandi."
                        )
                        ->send();
                } catch (\Throwable $e) {
                    Yii::warning('Gagal mengirim email reset password: ' . $e->getMessage(), __METHOD__);
                }
            }

            Yii::$app->session->setFlash(
                'success',
                'Jika email tersebut terdaftar, instruksi reset kata sandi telah dikirim ke email Anda.'
            );
            return $this->redirect(['/site/login']);
        }

        return $this->render('forgot-password');
    }

    /**
     * Halaman input kata sandi baru berdasarkan token bertanda tangan.
     */
    public function actionResetPassword(string $token): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $verified = $this->security->validateData($token, Yii::$app->request->cookieValidationKey);
        $data = is_string($verified) ? json_decode($verified, true) : null;
        if (
            !is_array($data)
            || empty($data['id'])
            || empty($data['exp'])
            || (int)$data['exp'] < time()
        ) {
            Yii::$app->session->setFlash('error', 'Tautan reset kata sandi tidak valid atau sudah kedaluwarsa.');
            return $this->redirect(['/site/forgot-password']);
        }

        $user = User::findOne(['id_user' => (int)$data['id']]);
        if ($user === null) {
            Yii::$app->session->setFlash('error', 'Akun pengguna tidak ditemukan.');
            return $this->redirect(['/site/login']);
        }

        if ($this->request->isPost) {
            $newPassword = (string)$this->request->post('new_password', '');
            $confirmPassword = (string)$this->request->post('confirm_password', '');

            if (mb_strlen($newPassword) < 6) {
                Yii::$app->session->setFlash('error', 'Kata sandi baru minimal 6 karakter.');
                return $this->refresh();
            }
            if ($newPassword !== $confirmPassword) {
                Yii::$app->session->setFlash('error', 'Konfirmasi kata sandi tidak cocok.');
                return $this->refresh();
            }

            $user->password = $this->security->generatePasswordHash($newPassword);
            if ($user->save(false, ['password'])) {
                Yii::$app->session->setFlash('success', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru.');
                return $this->redirect(['/site/login']);
            }
            Yii::$app->session->setFlash('error', 'Gagal memperbarui kata sandi.');
        }

        return $this->render('reset-password', ['user' => $user]);
    }
}
