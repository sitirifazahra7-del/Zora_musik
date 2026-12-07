<?php

/** @var yii\web\View $this */
/** @var app\models\Pemesanan $model */

use app\widgets\Icon;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Pesanan Terkirim — Zora Musik';
?>

<section class="booking-submitted">
    <div class="booking-submitted-icon" aria-hidden="true"><?= Icon::svg('check', 'zora-icon-lg') ?></div>
    <div class="booking-submitted-eyebrow">PESANAN BERHASIL DIKIRIM</div>
    <h1>Terima kasih sudah memilih Zora Musik!</h1>
    <p class="booking-submitted-message">
        Pesanan <strong>#<?= str_pad((string)$model->id_pemesanan, 4, '0', STR_PAD_LEFT) ?></strong>
        sudah masuk ke admin. Kami akan mengecek jadwal dan detail acaramu terlebih dahulu.
    </p>

    <div class="booking-submitted-next">
        <div class="booking-submitted-pulse" aria-hidden="true"></div>
        <div>
            <strong>Tunggu konfirmasi admin, ya</strong>
            <p>Invoice dan instruksi pembayaran akan muncul setelah pesanan disetujui. Kamu bisa memantau statusnya dari dashboard.</p>
        </div>
    </div>

    <div class="booking-submitted-details">
        <div>
            <span>Nama acara</span>
            <strong><?= Html::encode($model->nama_acara ?: 'Acara musik') ?></strong>
        </div>
        <div>
            <span>Tanggal acara</span>
            <strong><?= Html::encode(Yii::$app->formatter->asDate($model->tanggal_acara, 'd MMMM yyyy')) ?></strong>
        </div>
        <div>
            <span>Paket</span>
            <strong><?= Html::encode($model->paket?->nama_paket ?? 'Paket musik') ?></strong>
        </div>
    </div>

    <div class="booking-submitted-actions">
        <a href="<?= Url::to(['/pemesanan/view', 'id' => $model->id_pemesanan]) ?>" class="booking-submitted-primary">
            Lihat status pesanan
        </a>
        <a href="<?= Url::to(['/site/dashboard']) ?>" class="booking-submitted-secondary">
            Ke dashboard
        </a>
    </div>
</section>
