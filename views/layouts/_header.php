<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use app\widgets\Icon;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

$user = Yii::$app->user;
$isAdmin = !$user->isGuest && $user->identity->isAdmin();

$navLink = 'nav-link zora-nav-link';

// Menu utama: Beranda, Katalog, Pemesanan, Tentang
$items = [
    ['label' => 'Beranda', 'url' => ['/site/index'], 'options' => ['class' => 'zora-nav-primary-item'], 'linkOptions' => ['class' => $navLink]],
    ['label' => 'Katalog', 'url' => ['/paket/index'], 'options' => ['class' => 'zora-nav-primary-item'], 'linkOptions' => ['class' => $navLink]],
    ['label' => 'Pemesanan', 'url' => [$isAdmin ? '/pemesanan/index' : '/pemesanan/create'], 'options' => ['class' => 'zora-nav-primary-item'], 'linkOptions' => ['class' => $navLink]],
    ['label' => 'Tentang', 'url' => ['/site/about'], 'options' => ['class' => 'zora-nav-primary-item'], 'linkOptions' => ['class' => $navLink]],

];

if ($user->isGuest) {
    $items[] = [
        'label' => 'Daftar',
        'url' => ['/site/register'],
        'linkOptions' => ['class' => 'nav-link zora-nav-link zora-nav-link--soft zora-nav-register'],
    ];

    $items[] = [
        'label' => '<span class="zora-login-pill">'
            . Icon::svg('user', 'zora-login-icon')
            . '<span>Masuk</span>'
            . '</span>',
        'url' => ['/site/login'],
        'linkOptions' => ['class' => 'nav-link zora-nav-cta zora-nav-login', 'title' => 'Masuk ke akun'],
    ];
} else {
    $rawUserName = trim((string)($user->identity->nama ?? 'Pengguna'));
    $userName = Html::encode($rawUserName);
    $displayUserName = Html::encode((preg_split('/\s+/u', $rawUserName)[0] ?? '') ?: 'Pengguna');
    $userEmail = Html::encode($user->identity->email ?? '');
    $userInitial = mb_strtoupper(mb_substr($rawUserName ?: 'U', 0, 1));

    $triggerHtml = '<span class="zora-user-chip">'
        . '<span class="zora-user-avatar zora-user-initial">' . Html::encode($userInitial) . '</span>'
        . '<span class="zora-user-name">' . ($isAdmin ? 'Admin' : $displayUserName) . '</span>'
        . '</span>';

    $dropdownMenuItems = [
        [
            'label' => '<span class="zora-dd-head">'
                . '<span class="zora-dd-eyebrow">Masuk sebagai</span>'
                . '<span class="zora-dd-name">' . $userName . '</span>'
                . '<span class="zora-dd-mail">' . $userEmail . '</span>'
                . '</span>',
            'encode' => false,
            'options' => ['class' => 'zora-dd-header'],
        ],
        [
            'label' => '<span class="zora-dd-item">' . Icon::svg('home') . '<span>Dashboard</span></span>',
            'url' => ['/site/dashboard'],
            'linkOptions' => ['class' => 'zora-dd-link'],
        ],
    ];

    if ($isAdmin) {
        $dropdownMenuItems[] = [
            'label' => '<span class="zora-dd-item">' . Icon::svg('ticket') . '<span>Kelola pesanan</span></span>',
            'url' => ['/pemesanan/index'],
            'linkOptions' => ['class' => 'zora-dd-link'],
        ];
        $dropdownMenuItems[] = [
            'label' => '<span class="zora-dd-item">' . Icon::svg('box') . '<span>Kelola paket musik</span></span>',
            'url' => ['/paket/index'],
            'linkOptions' => ['class' => 'zora-dd-link'],
        ];
    } else {
        $dropdownMenuItems[] = [
            'label' => '<span class="zora-dd-item">' . Icon::svg('ticket') . '<span>Pesanan saya</span></span>',
            'url' => ['/pemesanan/index'],
            'linkOptions' => ['class' => 'zora-dd-link'],
        ];
        $dropdownMenuItems[] = [
            'label' => '<span class="zora-dd-item">' . Icon::svg('plus') . '<span>Pesan jadwal musik</span></span>',
            'url' => ['/pemesanan/create'],
            'linkOptions' => ['class' => 'zora-dd-link'],
        ];
    }

    $dropdownMenuItems[] = '-';

    $dropdownMenuItems[] = [
        'label' => '<span class="zora-dd-item is-danger">' . Icon::svg('logout') . '<span>Keluar dari akun</span></span>',
        'url' => ['/site/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class' => 'zora-dd-link is-danger',
        ],
    ];

    $notifQuery = \app\models\Pemesanan::find()->with(['paket', 'user']);
    if ($isAdmin) {
        $notifQuery->where(['or',
            ['admin_confirmed' => false],
            ['status_pemesanan' => [
                \app\models\Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP,
                \app\models\Pemesanan::STATUS_PEMESANAN_MENUNGGU_PELUNASAN,
            ]],
        ])->andWhere(['<>', 'status_pemesanan', \app\models\Pemesanan::STATUS_PEMESANAN_DIBATALKAN]);
    } else {
        $notifQuery->where(['id_user' => $user->id])
            ->andWhere(['in', 'status_pemesanan', [
                \app\models\Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP,
                \app\models\Pemesanan::STATUS_PEMESANAN_DP_DITERIMA,
                \app\models\Pemesanan::STATUS_PEMESANAN_MENUNGGU_PELUNASAN,
                \app\models\Pemesanan::STATUS_PEMESANAN_LUNAS,
            ]]);
    }
    $notifCount = (int)(clone $notifQuery)->count();
    $notifList = $notifQuery->orderBy(['updated_at' => SORT_DESC, 'id_pemesanan' => SORT_DESC])->limit(5)->all();

    $notifMenuItems = [
        [
            'label' => '<span class="zora-dd-head"><span class="zora-dd-eyebrow">Notifikasi</span><span class="zora-dd-name">'
                . ($isAdmin ? 'Aktivitas Pesanan' : 'Status Pesanan Anda')
                . '</span></span>',
            'encode' => false,
            'options' => ['class' => 'zora-dd-header'],
        ],
    ];
    if (empty($notifList)) {
        $notifMenuItems[] = [
            'label' => '<span class="zora-dd-item"><span>Belum ada notifikasi baru</span></span>',
            'encode' => false,
            'options' => ['class' => 'disabled'],
        ];
    } else {
        $notifStatusMap = [
            'menunggu_dp' => 'Menunggu DP',
            'dp_diterima' => 'DP diterima',
            'menunggu_pelunasan' => 'Menunggu pelunasan',
            'lunas' => 'Lunas',
            'selesai' => 'Selesai',
        ];
        foreach ($notifList as $nOrder) {
            $nTitle = $isAdmin
                ? '#' . $nOrder->id_pemesanan . ' · ' . Html::encode($nOrder->user->nama ?? 'Pelanggan')
                : '#' . $nOrder->id_pemesanan . ' · ' . Html::encode($nOrder->paket->nama_paket ?? 'Paket');
            $nSub = !$nOrder->admin_confirmed
                ? 'Menunggu konfirmasi'
                : ($notifStatusMap[$nOrder->status_pemesanan] ?? $nOrder->status_pemesanan);
            $notifMenuItems[] = [
                'label' => '<span class="zora-dd-item flex-col items-start gap-0.5">'
                    . '<span class="font-semibold text-xs text-white">' . $nTitle . '</span>'
                    . '<span class="text-[11px] text-amber-300">' . Html::encode($nSub) . '</span>'
                    . '</span>',
                'url' => ['/pemesanan/view', 'id' => $nOrder->id_pemesanan],
                'linkOptions' => ['class' => 'zora-dd-link'],
            ];
        }
    }

    $bellBadge = $notifCount > 0
        ? '<span class="ml-1 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-amber-500 text-black">' . $notifCount . '</span>'
        : '';
    $bellIcon = '<span class="inline-flex items-center gap-1" title="Notifikasi">'
        . '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">'
        . '<path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>'
        . '</svg>'
        . $bellBadge
        . '</span>';

    $items[] = [
        'label' => $bellIcon,
        'items' => $notifMenuItems,
        'options' => ['class' => 'nav-item dropdown zora-nav-user'],
        'linkOptions' => ['class' => 'nav-link zora-user-toggle', 'aria-label' => 'Notifikasi status pesanan'],
        'dropdownOptions' => ['class' => 'dropdown-menu dropdown-menu-end zora-dropdown'],
    ];

    $items[] = [
        'label' => $triggerHtml,
        'items' => $dropdownMenuItems,
        'options' => ['class' => 'nav-item dropdown zora-nav-user zora-nav-account'],
        'linkOptions' => ['class' => 'nav-link zora-user-toggle'],
        'dropdownOptions' => ['class' => 'dropdown-menu dropdown-menu-end zora-dropdown'],
    ];
}
?>

<header id="header">
    <?php NavBar::begin([
        'brandLabel' => $this->render('_logo', ['height' => 34]),
        'brandUrl' => Yii::$app->homeUrl,
        'brandOptions' => ['class' => 'zora-brand'],
        'options' => [
            'class' => 'navbar-expand-md navbar-dark fixed-top zora-navbar',
            'aria-label' => 'Navigasi utama Zora Musik',
        ],
    ]) ?>
    <?= Nav::widget([
        'options' => [
            'class' => 'navbar-nav align-items-md-center gap-1 zora-main-nav'
                . ($user->isGuest ? ' zora-main-nav--guest' : ''),
        ],
        'encodeLabels' => false,
        'items' => $items,
    ]) ?>
    <?php NavBar::end() ?>
</header>
