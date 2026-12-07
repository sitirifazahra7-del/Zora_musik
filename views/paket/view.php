<?php

use app\widgets\Icon;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Paket $model */

$this->title = $model->nama_paket . ' — Zora Musik';

$user = Yii::$app->user;
$isAdmin = !$user->isGuest && $user->identity->isAdmin();
$isActive = (bool)$model->is_active;
$harga = (float)$model->harga;
$dp = $harga * 0.5;
$features = preg_split('/\R+/', trim((string)$model->deskripsi), -1, PREG_SPLIT_NO_EMPTY) ?: [];

$gambarUrl = null;
if (!empty($model->gambar)) {
    if (file_exists(Yii::getAlias('@webroot/images/paket/' . $model->gambar))) {
        $gambarUrl = Yii::getAlias('@web/images/paket/' . $model->gambar);
    } elseif (file_exists(Yii::getAlias('@webroot/images/' . $model->gambar))) {
        $gambarUrl = Yii::getAlias('@web/images/' . $model->gambar);
    } elseif (file_exists(Yii::getAlias('@webroot/uploads/' . $model->gambar))) {
        $gambarUrl = Yii::getAlias('@web/uploads/' . $model->gambar);
    }
}
if ($gambarUrl === null) {
    $fallbackPhotos = [
        'paket-zora-band-1.jpg',
        'paket-zora-band-2.jpg',
        'paket-zora-band-3.jpg',
    ];
    $fallbackFile = $fallbackPhotos[(int)$model->id_paket % count($fallbackPhotos)];
    if (file_exists(Yii::getAlias('@webroot/uploads/' . $fallbackFile))) {
        $gambarUrl = Yii::getAlias('@web/uploads/' . $fallbackFile);
    }
}

$namaLower = strtolower((string)$model->nama_paket);
if (str_contains($namaLower, 'soundsystem')) {
    $packageIcon = 'speaker';
} elseif (strcasecmp((string)$model->nama_paket, 'KIM') === 0) {
    $packageIcon = 'party';
} elseif (str_contains($namaLower, 'acoustic')) {
    $packageIcon = 'guitar';
} elseif (str_contains($namaLower, 'orgen')) {
    $packageIcon = 'piano';
} else {
    $packageIcon = 'mic';
}
?>
<div class="paket-detail">
    <a href="<?= Url::to(['index']) ?>" class="catalog-back-link">
        <?= Icon::svg('arrow-left', 'zora-inline-icon') ?> Balik ke katalog
    </a>

    <header class="catalog-detail-heading">
        <span class="catalog-eyebrow"><?= $isActive ? 'Pilihan buat acaramu' : 'Paket sebelumnya' ?></span>
        <div class="catalog-detail-title-row">
            <span class="zora-detail-mark" aria-hidden="true"><?= Icon::svg($packageIcon, 'zora-package-icon') ?></span>
            <h1><?= Html::encode($model->nama_paket) ?></h1>
        </div>
        <?php if (!empty($totalReviews)): ?>
            <div class="mt-2 inline-flex items-center gap-2 rounded-full border border-amber-500/30 bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-300">
                <span>★ <?= number_format((float)$avgRating, 1) ?> / 5.0</span>
                <span class="text-neutral-400 font-normal">dari <?= (int)$totalReviews ?> ulasan pelanggan</span>
            </div>
        <?php endif ?>
        <p>
            <?= $isActive
                ? 'Cek isi paketnya, lalu pesan kalau sudah cocok. Kami siap bantu bikin acaramu makin berkesan.'
                : 'Paket ini sudah tidak tersedia untuk pemesanan baru, tetapi detailnya tetap disimpan untuk riwayat.' ?>
        </p>
    </header>

    <?php if ($gambarUrl): ?>
        <div class="catalog-detail-media">
            <img src="<?= $gambarUrl ?>" alt="<?= Html::encode($model->nama_paket) ?>" class="catalog-detail-img">
        </div>
    <?php endif ?>

    <div class="catalog-detail-layout">
        <section class="catalog-detail-includes">
            <div class="catalog-detail-section-heading">
                <span>Isi paket</span>
                <h2>Yang sudah termasuk</h2>
            </div>
            <?php if ($features): ?>
                <ul class="catalog-includes catalog-detail-list">
                    <?php foreach ($features as $item): ?>
                        <li>
                            <span class="catalog-check" aria-hidden="true"><?= Icon::svg('check', 'zora-check-icon') ?></span>
                            <span><?= Html::encode($item) ?></span>
                        </li>
                    <?php endforeach ?>
                </ul>
            <?php else: ?>
                <p class="catalog-no-details">Detail paket bisa ditanyakan ke tim Zora Musik.</p>
            <?php endif ?>

            <?php if ($isAdmin): ?>
                <div class="catalog-admin-tools">
                    <span>Kelola paket</span>
                    <div>
                        <a href="<?= Url::to(['update', 'id_paket' => $model->id_paket]) ?>"><?= Icon::svg('edit', 'zora-inline-icon') ?> Edit</a>
                        <a href="<?= Url::to(['delete', 'id_paket' => $model->id_paket]) ?>"
                           data-method="post"
                           data-confirm="Hapus paket ini?"><?= Icon::svg('trash', 'zora-inline-icon') ?> Hapus</a>
                    </div>
                </div>
            <?php endif ?>
        </section>

        <aside class="catalog-detail-price">
            <span class="catalog-category"><?= $isActive ? 'Harga per acara' : 'Arsip paket' ?></span>
            <div class="catalog-detail-amount">Rp <?= number_format($harga, 0, ',', '.') ?></div>
            <?php if ($isActive && !$isAdmin): ?>
                <div class="catalog-detail-payment">
                    <span>DP 50% bila pilih pembayaran DP</span>
                    <strong>Rp <?= number_format($dp, 0, ',', '.') ?></strong>
                </div>
                <a href="<?= Url::to(['/pemesanan/create', 'id_paket' => $model->id_paket]) ?>" class="catalog-book-button catalog-book-button-wide">
                    Pilih paket ini
                </a>
                <p class="catalog-detail-note">Kamu bisa memilih DP atau langsung lunas saat mengisi form pemesanan.</p>
            <?php elseif (!$isActive): ?>
                <p class="catalog-detail-note">Paket lama ini tidak bisa dipilih untuk pemesanan baru.</p>
            <?php else: ?>
                <p class="catalog-detail-note">Akun admin tidak dapat membuat pesanan pelanggan.</p>
            <?php endif ?>
        </aside>
    </div>

    <?php if (!empty($reviews)): ?>
        <section class="mt-10 pt-8 border-t border-neutral-800/80">
            <div class="mb-5">
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-300">Ulasan Pelanggan</span>
                <h2 class="text-2xl font-bold text-white mt-1">Pengalaman pelanggan untuk paket ini</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach ($reviews as $review): ?>
                    <article class="rounded-2xl border border-neutral-800 bg-[#0e0c08] p-5 space-y-2.5">
                        <div class="flex items-center justify-between text-xs">
                            <div class="text-amber-400 text-sm" aria-label="Rating <?= (int)$review->rating ?> dari 5">
                                <?= str_repeat('★', (int)$review->rating) . str_repeat('☆', 5 - (int)$review->rating) ?>
                            </div>
                            <span class="text-neutral-500"><?= date('d M Y', strtotime($review->tanggal_acara)) ?></span>
                        </div>
                        <p class="text-xs text-neutral-300 leading-relaxed">
                            <?= !empty($review->ulasan)
                                ? nl2br(Html::encode($review->ulasan))
                                : 'Memberikan penilaian ' . (int)$review->rating . ' bintang.' ?>
                        </p>
                        <div class="text-xs font-semibold text-white pt-1">
                            — <?= Html::encode($review->user?->nama ?? 'Pelanggan') ?>
                        </div>
                    </article>
                <?php endforeach ?>
            </div>
        </section>
    <?php endif ?>
</div>
