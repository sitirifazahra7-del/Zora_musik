<?php

/** @var yii\web\View $this */
/** @var app\models\Pemesanan $model */

use app\models\Pemesanan;
use app\widgets\Icon;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Invoice #' . str_pad((string)$model->id_pemesanan, 5, '0', STR_PAD_LEFT) . ' — Zora Musik';

$total = (float)$model->total_biaya;
$amountDue = match ($model->status_pemesanan) {
    Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP => $model->jenis_pembayaran_awal === 'Lunas' ? $total : $total * 0.5,
    Pemesanan::STATUS_PEMESANAN_MENUNGGU_PELUNASAN => $total * 0.5,
    default => 0.0,
};
?>

<div class="invoice-page">
    <div class="invoice-toolbar">
        <a href="<?= Url::to(['/site/dashboard']) ?>" class="invoice-back-link"><?= Icon::svg('arrow-left', 'zora-inline-icon') ?> Kembali ke dashboard</a>
        <button type="button" class="invoice-print-button" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <article class="invoice-sheet">
        <header class="invoice-header">
            <div>
                <div class="invoice-brand">ZORA <span>MUSIK</span></div>
                <p>Hiburan Musik Langsung &amp; Produksi Akustik</p>
            </div>
            <div class="invoice-heading">
                <div class="invoice-kicker">INVOICE PEMESANAN</div>
                <h1>#<?= str_pad((string)$model->id_pemesanan, 5, '0', STR_PAD_LEFT) ?></h1>
                <div class="invoice-status"><?= Html::encode(ucfirst(str_replace('_', ' ', $model->status_pemesanan))) ?></div>
            </div>
        </header>

        <section class="invoice-meta-grid">
            <div>
                <div class="invoice-label">DITERBITKAN UNTUK</div>
                <div class="invoice-strong"><?= Html::encode($model->user?->nama ?? '-') ?></div>
                <div><?= Html::encode($model->user?->email ?? '-') ?></div>
                <div><?= Html::encode($model->user?->no_telepon ?? '-') ?></div>
            </div>
            <div>
                <div class="invoice-label">DETAIL INVOICE</div>
                <div>No. Pesanan: <strong>#<?= (int)$model->id_pemesanan ?></strong></div>
                <div>Tanggal dibuat: <strong><?= Yii::$app->formatter->asDate($model->tanggal_pemesanan, 'd MMMM yyyy') ?></strong></div>
                <div>Tanggal acara: <strong><?= Yii::$app->formatter->asDate($model->tanggal_acara, 'd MMMM yyyy') ?></strong></div>
                <div>Metode pembayaran: <strong><?= $model->metode_pembayaran === Pemesanan::METODE_PEMBAYARAN_E_WALLET ? 'E-Wallet' : 'Transfer Bank' ?></strong></div>
            </div>
        </section>

        <section class="invoice-event-card">
            <div class="invoice-label">DETAIL ACARA</div>
            <div class="invoice-event-name"><?= Html::encode($model->nama_acara ?: 'Acara musik') ?></div>
            <div><?= Html::encode($model->paket?->nama_paket ?? 'Paket musik') ?></div>
            <div><?= Html::encode($model->lokasi_acara) ?></div>
            <?php if ($model->waktu_mulai): ?>
                <div><?= Html::encode(substr((string)$model->waktu_mulai, 0, 5)) ?> WIB · <?= (int)$model->durasi_jam ?> jam</div>
            <?php endif ?>
        </section>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong><?= Html::encode($model->paket?->nama_paket ?? 'Paket musik') ?></strong>
                        <small>Layanan musik untuk <?= Html::encode($model->nama_acara ?: 'acara') ?></small>
                    </td>
                    <td>Rp <?= number_format($total, 0, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>

        <section class="invoice-totals">
            <div><span>Total pesanan</span><strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></div>
            <div class="invoice-due">
                <span><?= $amountDue > 0 ? 'Pembayaran saat ini' : 'Sisa pembayaran' ?></span>
                <strong><?= $amountDue > 0 ? 'Rp ' . number_format($amountDue, 0, ',', '.') : 'Rp 0' ?></strong>
            </div>
        </section>

        <footer class="invoice-footer">
            <strong>Terima kasih telah memilih Zora Musik!</strong>
            <p><?= $amountDue > 0
                ? 'Silakan unggah bukti pembayaran melalui halaman detail pesanan.'
                : 'Tidak ada tagihan yang perlu dibayar saat ini.' ?></p>
            <a href="<?= Url::to(['/pemesanan/view', 'id' => $model->id_pemesanan]) ?>">Buka detail pesanan</a>
        </footer>
    </article>
</div>
