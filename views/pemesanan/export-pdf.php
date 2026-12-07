<?php

/** @var yii\web\View $this */
/** @var app\models\Pemesanan[] $orders */
/** @var string $statusFilter */
/** @var float $totalNilai */

use app\models\Pemesanan;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Laporan Pemesanan PDF — Zora Musik';

$filterLabels = [
    ''                    => 'Semua Status',
    'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
    'menunggu_dp'         => 'Menunggu DP / Pembayaran Awal',
    'dp_diterima'         => 'DP Diterima',
    'menunggu_pelunasan'  => 'Menunggu Pelunasan',
    'belum_lunas'         => 'Belum Lunas',
    'lunas'               => 'Lunas',
    'selesai'             => 'Selesai',
    'dibatalkan'          => 'Batal',
];

$statusLabels = [
    'menunggu_dp'        => 'Menunggu DP',
    'dp_diterima'        => 'DP Diterima',
    'menunggu_pelunasan' => 'Menunggu Pelunasan',
    'lunas'              => 'Lunas & Terjadwal',
    'selesai'            => 'Selesai',
    'dibatalkan'         => 'Dibatalkan',
];
?>
<style>
    @media print {
        body, html { background: #ffffff !important; color: #111827 !important; }
        .pdf-toolbar { display: none !important; }
        .pdf-sheet { box-shadow: none !important; border: none !important; margin: 0 !important; max-width: 100% !important; }
    }
</style>

<div class="max-w-5xl mx-auto py-8 px-4 text-neutral-900">
    <div class="pdf-toolbar flex flex-wrap items-center justify-between gap-3 mb-6">
        <a href="<?= Url::to(['/pemesanan/index', 'status' => $statusFilter]) ?>"
           class="px-4 py-2 rounded-xl border border-neutral-700 bg-neutral-900 text-neutral-200 text-xs font-semibold hover:border-amber-400 transition">
            ← Kembali ke Kelola Pesanan
        </a>
        <button type="button" onclick="window.print()"
                class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-black text-xs font-bold uppercase tracking-wider transition cursor-pointer">
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="pdf-sheet bg-white text-neutral-900 rounded-2xl border border-neutral-200 shadow-xl p-8">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-6 border-b border-neutral-200">
            <div>
                <div class="text-xs font-bold tracking-widest uppercase text-amber-700">ZORA MUSIK</div>
                <h1 class="text-2xl font-bold text-neutral-900 mt-1">Laporan Pemesanan Layanan</h1>
                <p class="text-xs text-neutral-500 mt-1">
                    Filter: <strong><?= Html::encode($filterLabels[$statusFilter] ?? $statusFilter) ?></strong>
                    · Dicetak: <?= date('d M Y, H:i') ?> WIB
                </p>
            </div>
            <div class="text-left sm:text-right">
                <div class="text-xs text-neutral-500">Total Pesanan</div>
                <div class="text-xl font-bold text-neutral-900"><?= count($orders) ?> pesanan</div>
                <div class="text-xs text-neutral-600 mt-1">
                    Total Nilai Aktif: <strong>Rp <?= number_format($totalNilai, 0, ',', '.') ?></strong>
                </div>
            </div>
        </div>

        <?php if (empty($orders)): ?>
            <div class="py-12 text-center text-sm text-neutral-500">
                Tidak ada data pemesanan untuk filter status ini.
            </div>
        <?php else: ?>
            <div class="overflow-x-auto mt-6">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b-2 border-neutral-300 text-neutral-700 uppercase tracking-wider bg-neutral-100">
                            <th class="py-2.5 px-3">ID</th>
                            <th class="py-2.5 px-3">Pelanggan</th>
                            <th class="py-2.5 px-3">Paket</th>
                            <th class="py-2.5 px-3">Tanggal Acara</th>
                            <th class="py-2.5 px-3">Lokasi</th>
                            <th class="py-2.5 px-3">Total</th>
                            <th class="py-2.5 px-3">Status</th>
                            <th class="py-2.5 px-3 text-center">Rating</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        <?php foreach ($orders as $order): ?>
                            <?php
                            $statusText = !$order->admin_confirmed && $order->status_pemesanan !== Pemesanan::STATUS_PEMESANAN_DIBATALKAN
                                ? 'Menunggu Konfirmasi'
                                : ($order->status_pemesanan === Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP && $order->jenis_pembayaran_awal === 'Lunas'
                                    ? 'Menunggu Pembayaran Penuh'
                                    : ($statusLabels[$order->status_pemesanan] ?? $order->status_pemesanan));
                            ?>
                            <tr>
                                <td class="py-2.5 px-3 font-semibold">#<?= str_pad((string)$order->id_pemesanan, 4, '0', STR_PAD_LEFT) ?></td>
                                <td class="py-2.5 px-3"><?= Html::encode($order->user?->nama ?? '-') ?></td>
                                <td class="py-2.5 px-3"><?= Html::encode($order->paket?->nama_paket ?? '-') ?></td>
                                <td class="py-2.5 px-3 whitespace-nowrap"><?= date('d M Y', strtotime($order->tanggal_acara)) ?></td>
                                <td class="py-2.5 px-3"><?= Html::encode($order->lokasi_acara) ?></td>
                                <td class="py-2.5 px-3 whitespace-nowrap font-medium">Rp <?= number_format((float)$order->total_biaya, 0, ',', '.') ?></td>
                                <td class="py-2.5 px-3 whitespace-nowrap"><?= Html::encode($statusText) ?></td>
                                <td class="py-2.5 px-3 text-center"><?= $order->rating !== null ? (int)$order->rating . '/5' : '-' ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php endif ?>
    </div>
</div>
