<?php

declare(strict_types=1);

/** @var app\models\User $user */
/** @var bool $isAdmin */
/** @var int $pendingOrders */

use app\widgets\Icon;
use yii\helpers\Html;
use yii\helpers\Url;

$menuItems = $isAdmin
    ? [
        ['label' => 'Dashboard', 'url' => ['/site/dashboard'], 'icon' => 'home'],
        ['label' => 'Kelola pesanan', 'url' => ['/pemesanan/index'], 'icon' => 'ticket'],
        ['label' => 'Kelola tanggal', 'url' => ['/pemesanan/manage-dates'], 'icon' => 'calendar'],
        ['label' => 'Kelola paket', 'url' => ['/paket/index'], 'icon' => 'box'],
        ['label' => 'Tambah paket', 'url' => ['/paket/create'], 'icon' => 'plus'],
    ]
    : [
        ['label' => 'Dashboard', 'url' => ['/site/dashboard'], 'icon' => 'home'],
        ['label' => 'Pesanan saya', 'url' => ['/pemesanan/index'], 'icon' => 'ticket'],
        ['label' => 'Pesan layanan', 'url' => ['/pemesanan/create'], 'icon' => 'plus'],
        ['label' => 'Jelajahi paket', 'url' => ['/paket/index'], 'icon' => 'box'],
        ['label' => 'Profil saya', 'url' => ['/site/profile'], 'icon' => 'user'],
    ];

$currentRoute = Yii::$app->controller->route;
?>

<aside class="dashboard-sidebar" aria-label="Navigasi dashboard">
    <div class="dashboard-brand">
        <div class="dashboard-brand-mark dashboard-brand-mark--logo">
            <img src="<?= Yii::getAlias('@web') ?>/images/zora-mark.svg" alt="" aria-hidden="true">
        </div>
        <div>
            <div class="dashboard-brand-name">Zora Musik</div>
            <div class="dashboard-brand-caption"><?= $isAdmin ? 'Ruang admin' : 'Ruang pelanggan' ?></div>
        </div>
    </div>

    <div class="dashboard-user">
        <div class="dashboard-avatar"><?= Html::encode(mb_strtoupper(mb_substr($user->nama, 0, 1))) ?></div>
        <div class="min-w-0">
            <div class="dashboard-user-name"><?= Html::encode($user->nama) ?></div>
            <div class="dashboard-user-role"><?= $isAdmin ? 'ADMIN' : 'PELANGGAN' ?></div>
        </div>
    </div>

    <nav class="dashboard-nav">
        <div class="dashboard-nav-label">MENU</div>
        <?php foreach ($menuItems as $item): ?>
            <?php
            $route = trim(implode('/', $item['url']), '/');
            $isCurrent = $currentRoute === $route;
            ?>
            <a href="<?= Url::to($item['url']) ?>"
               class="dashboard-nav-link<?= $isCurrent ? ' is-active' : '' ?>"
               <?= $isCurrent ? 'aria-current="page"' : '' ?>>
                <span class="dashboard-nav-icon" aria-hidden="true"><?= Icon::svg($item['icon'], 'dashboard-nav-svg') ?></span>
                <span><?= Html::encode($item['label']) ?></span>
                <?php if ($item['label'] === 'Kelola pesanan' && $pendingOrders > 0): ?>
                    <span class="dashboard-nav-count"><?= $pendingOrders ?></span>
                <?php endif ?>
            </a>
        <?php endforeach ?>
    </nav>

    <a href="<?= Url::to(['/site/index']) ?>" class="dashboard-home-link">
        <?= Icon::svg('arrow-left', 'dashboard-inline-icon') ?> Kembali ke beranda
    </a>
    <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'dashboard-logout-form']) ?>
        <?= Html::submitButton('Keluar dari akun', ['class' => 'dashboard-logout-button']) ?>
    <?= Html::endForm() ?>
</aside>
