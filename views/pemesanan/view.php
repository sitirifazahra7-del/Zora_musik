<?php

/** @var yii\web\View $this */
/** @var app\models\Pemesanan $model */
/** @var bool $isAdmin */

use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Pemesanan;
use app\models\Pembayaran;
use app\widgets\Icon;

$this->title = 'Rincian Pesanan #' . $model->id_pemesanan . ' — Zora Musik';

$total  = (float)$model->total_biaya;
$dp     = $total * 0.5;
$pelunasan = $total - $dp;

// ── Status Config ─────────────────────────────────────────────────
$statusLabels = [
    'menunggu_dp'       => 'Menunggu DP',
    'dp_diterima'       => 'DP Diterima',
    'menunggu_pelunasan'=> 'Menunggu Pelunasan',
    'lunas'             => 'Lunas & Terjadwal',
    'selesai'           => 'Pesanan Selesai',
    'dibatalkan'        => 'Dibatalkan',
];
$statusColors = [
    'menunggu_dp'       => ['badge' => 'bg-amber-500/15 text-amber-400 border-amber-500/40', 'dot' => 'bg-amber-400', 'bar' => 'from-amber-500/20 to-amber-500/5'],
    'dp_diterima'       => ['badge' => 'bg-blue-500/15 text-blue-400 border-blue-500/40',   'dot' => 'bg-blue-400',   'bar' => 'from-blue-500/20 to-blue-500/5'],
    'menunggu_pelunasan'=> ['badge' => 'bg-purple-500/15 text-purple-400 border-purple-500/40','dot'=>'bg-purple-400', 'bar' => 'from-purple-500/20 to-purple-500/5'],
    'lunas'             => ['badge' => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/40','dot'=>'bg-emerald-400','bar' => 'from-emerald-500/20 to-emerald-500/5'],
    'selesai'           => ['badge' => 'bg-teal-500/15 text-teal-400 border-teal-500/40',   'dot' => 'bg-teal-400',   'bar' => 'from-teal-500/20 to-teal-500/5'],
    'dibatalkan'        => ['badge' => 'bg-red-500/15 text-red-400 border-red-500/40',      'dot' => 'bg-red-400',    'bar' => 'from-red-500/20 to-red-500/5'],
];
$statusCfg   = $statusColors[$model->status_pemesanan] ?? ['badge' => 'bg-neutral-800 text-neutral-300 border-neutral-700', 'dot' => 'bg-neutral-400', 'bar' => 'from-neutral-800 to-neutral-900'];
$statusLabel = $statusLabels[$model->status_pemesanan] ?? ucfirst((string)$model->status_pemesanan);
if ($model->status_pemesanan === Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP && $model->jenis_pembayaran_awal === 'Lunas') {
    $statusLabel = 'Menunggu Pembayaran Penuh';
}
if (!$model->admin_confirmed && $model->status_pemesanan !== 'dibatalkan') {
    $statusLabel = 'Menunggu Konfirmasi Admin';
}

// Check payments
$dpPembayaran = Pembayaran::find()
    ->where(['id_pemesanan' => $model->id_pemesanan, 'jenis_pembayaran' => Pembayaran::JENIS_PEMBAYARAN_DP])
    ->orderBy(['tanggal_bayar' => SORT_DESC])
    ->one();
$verifiedPaymentTotal = (float)(Pembayaran::find()
    ->where(['id_pemesanan' => $model->id_pemesanan])
    ->andWhere(['status_verifikasi' => Pembayaran::STATUS_VERIFIKASI_DITERIMA])
    ->sum('jumlah_bayar') ?: 0);
$possibleRefund = $verifiedPaymentTotal * 0.5;
$pelunasanPembayaran = Pembayaran::find()
    ->where(['id_pemesanan' => $model->id_pemesanan, 'jenis_pembayaran' => Pembayaran::JENIS_PEMBAYARAN_PELUNASAN])
    ->orderBy(['tanggal_bayar' => SORT_DESC])
    ->one();

$initialPaymentIsFull = $model->jenis_pembayaran_awal === 'Lunas';
$firstPayment = $initialPaymentIsFull ? $pelunasanPembayaran : $dpPembayaran;
$paymentDeadlineTimestamp = $model->batas_pembayaran !== null
    ? strtotime((string)$model->batas_pembayaran)
    : false;
$showPaymentDeadline = $model->status_pemesanan === Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP
    && $model->admin_confirmed
    && $paymentDeadlineTimestamp !== false
    && (!$firstPayment || $firstPayment->status_verifikasi === Pembayaran::STATUS_VERIFIKASI_DITOLAK);

// Timeline Steps calculation (Shopee-style order progress)
$isCanceled = $model->status_pemesanan === Pemesanan::STATUS_PEMESANAN_DIBATALKAN;
$isConfirmed = (bool)$model->admin_confirmed;
$isDpPaid = ($dpPembayaran && $dpPembayaran->status_verifikasi === Pembayaran::STATUS_VERIFIKASI_DITERIMA)
            || ($initialPaymentIsFull && $pelunasanPembayaran && $pelunasanPembayaran->status_verifikasi === Pembayaran::STATUS_VERIFIKASI_DITERIMA);
$isLunas = in_array($model->status_pemesanan, [Pemesanan::STATUS_PEMESANAN_LUNAS, Pemesanan::STATUS_PEMESANAN_SELESAI], true)
           || ($pelunasanPembayaran && $pelunasanPembayaran->status_verifikasi === Pembayaran::STATUS_VERIFIKASI_DITERIMA);
$isSelesai = $model->status_pemesanan === Pemesanan::STATUS_PEMESANAN_SELESAI;

$shopeeSteps = [
    [
        'title' => 'Pesanan Dibuat',
        'time'  => date('d M Y, H:i', strtotime($model->tanggal_pemesanan)),
        'done'  => true,
        'active'=> false,
    ],
    [
        'title' => 'Konfirmasi Admin',
        'time'  => $isConfirmed ? 'Telah Dikonfirmasi' : ($isCanceled ? 'Dibatalkan' : 'Sedang Ditinjau'),
        'done'  => $isConfirmed,
        'active'=> !$isConfirmed && !$isCanceled,
    ],
    [
        'title' => $initialPaymentIsFull ? 'Pembayaran Penuh' : 'Pembayaran DP',
        'time'  => $isDpPaid ? 'Lunas / Diverifikasi' : ($isConfirmed && !$isCanceled ? 'Menunggu Pembayaran' : 'Belum Bayar'),
        'done'  => $isDpPaid,
        'active'=> $isConfirmed && !$isDpPaid && !$isCanceled,
    ],
    [
        'title' => 'Pelunasan',
        'time'  => $isLunas ? 'Lunas' : ($isDpPaid && !$isCanceled ? 'Menunggu Pelunasan' : 'Belum Lunas'),
        'done'  => $isLunas,
        'active'=> $isDpPaid && !$isLunas && !$isCanceled,
    ],
    [
        'title' => 'Acara Selesai',
        'time'  => $isSelesai ? 'Selesai' : ($isLunas && !$isCanceled ? 'Jadwal Terkunci' : 'Menunggu'),
        'done'  => $isSelesai,
        'active'=> $isLunas && !$isSelesai && !$isCanceled,
    ],
];

// Package Image Resolution
$gambarUrl = null;
if (!empty($model->paket?->gambar)) {
    if (file_exists(Yii::getAlias('@webroot/images/paket/' . $model->paket->gambar))) {
        $gambarUrl = Yii::getAlias('@web/images/paket/' . $model->paket->gambar);
    } elseif (file_exists(Yii::getAlias('@webroot/images/' . $model->paket->gambar))) {
        $gambarUrl = Yii::getAlias('@web/images/' . $model->paket->gambar);
    } elseif (file_exists(Yii::getAlias('@webroot/uploads/' . $model->paket->gambar))) {
        $gambarUrl = Yii::getAlias('@web/uploads/' . $model->paket->gambar);
    }
}
?>

<?php /* ── FLASH MESSAGES ─────────────────────────── */ ?>
<?php foreach (['success', 'warning', 'error', 'info'] as $type): ?>
    <?php if (Yii::$app->session->hasFlash($type)): ?>
        <?php
        $flashColors = [
            'success' => 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300',
            'warning' => 'border-amber-500/30 bg-amber-500/10 text-amber-300',
            'error'   => 'border-red-500/30 bg-red-500/10 text-red-300',
            'info'    => 'border-blue-500/30 bg-blue-500/10 text-blue-300',
        ];
        $flashIcons = [
            'success' => Icon::svg('check', 'zora-flash-icon'),
            'warning' => Icon::svg('alert', 'zora-flash-icon'),
            'error'   => Icon::svg('close', 'zora-flash-icon'),
            'info'    => Icon::svg('info', 'zora-flash-icon'),
        ];
        ?>
        <div class="mb-5 flex items-start gap-3 px-4 py-3 rounded-xl border text-sm <?= $flashColors[$type] ?>">
            <span class="mt-0.5"><?= $flashIcons[$type] ?></span>
            <span><?= Html::encode(Yii::$app->session->getFlash($type)) ?></span>
        </div>
    <?php endif ?>
<?php endforeach ?>

<div class="pemesanan-shopee-view max-w-4xl mx-auto pb-24 px-2 sm:px-4 space-y-4">

    <?php /* ── BACK NAVIGATION ────────────────────────────── */ ?>
    <div class="flex items-center justify-between pb-1">
        <a href="<?= Url::to(['/pemesanan/index']) ?>"
           class="inline-flex items-center gap-2 text-xs text-neutral-400 hover:text-amber-400 transition-colors group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Pesanan
        </a>
        <div class="text-xs text-neutral-500 font-mono">
            No. Pesanan: <span class="text-neutral-300 font-bold">#<?= str_pad((string)$model->id_pemesanan, 4, '0', STR_PAD_LEFT) ?></span>
        </div>
    </div>

    <?php /* ── SHOPEE CARD 1: STATUS & TIMELINE TRACKER ───── */ ?>
    <section class="rounded-2xl border border-neutral-800 bg-[#0e0c08] overflow-hidden shadow-xl">
        <?php /* Top Status Banner */ ?>
        <div class="p-5 md:p-6 bg-gradient-to-r <?= $statusCfg['bar'] ?> border-b border-neutral-800/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-amber-400">Status Pesanan</div>
                <h1 class="text-xl md:text-2xl font-bold text-white mt-0.5">
                    <?= Html::encode($statusLabel) ?>
                </h1>
                <p class="text-xs text-neutral-400 mt-1">
                    <?php if ($isCanceled): ?>
                        Pesanan ini telah dibatalkan. Hubungi admin jika membutuhkan bantuan pengembalian dana.
                    <?php elseif (!$model->admin_confirmed): ?>
                        Admin sedang meninjau ketersediaan tim dan detail acara Anda.
                    <?php elseif ($model->status_pemesanan === 'menunggu_dp'): ?>
                        <?= $initialPaymentIsFull
                            ? 'Silakan transfer pembayaran penuh (100%) agar jadwal panggung resmi terkunci.'
                            : 'Silakan transfer uang muka (DP) agar jadwal panggung resmi terkunci.' ?>
                    <?php elseif ($model->status_pemesanan === 'menunggu_pelunasan'): ?>
                        Uang muka telah diverifikasi. Harap selesaikan pelunasan sebelum tanggal acara.
                    <?php elseif ($model->status_pemesanan === 'lunas'): ?>
                        Pembayaran lunas! Tim Zora Musik siap tampil di acara Anda.
                    <?php elseif ($model->status_pemesanan === 'selesai'): ?>
                        Pertunjukan selesai. Terima kasih telah mempercayakan hiburan acara pada Zora Musik.
                    <?php else: ?>
                        Rincian status reservasi Anda dapat dipantau di halaman ini.
                    <?php endif ?>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
                <?php if ($isAdmin && !empty($model->user->no_telepon)): ?>
                    <?php
                    $waDigits = preg_replace('/\D+/', '', (string)$model->user->no_telepon);
                    if (str_starts_with($waDigits, '0')) {
                        $waDigits = '62' . substr($waDigits, 1);
                    }
                    $waText = sprintf(
                        "Halo %s, ini dari admin Zora Musik. Status pesanan #%d (%s) untuk tanggal %s saat ini: %s.",
                        (string)($model->user->nama ?? 'Pelanggan'),
                        (int)$model->id_pemesanan,
                        (string)($model->paket->nama_paket ?? 'Paket Musik'),
                        date('d M Y', strtotime((string)$model->tanggal_acara)),
                        $statusLabel
                    );
                    $waUrl = 'https://wa.me/' . $waDigits . '?text=' . rawurlencode($waText);
                    ?>
                    <a href="<?= Html::encode($waUrl) ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-500/15 border border-emerald-500/35 text-emerald-300 hover:bg-emerald-500/25 transition">
                        Kirim WA Pelanggan
                    </a>
                <?php endif ?>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider border <?= $statusCfg['badge'] ?>">
                    <span class="w-2 h-2 rounded-full <?= $statusCfg['dot'] ?> animate-pulse"></span>
                    <?= $statusLabel ?>
                </span>
            </div>
        </div>

        <?php /* Shopee Horizontal Step Tracker */ ?>
        <div class="p-5 md:p-6 overflow-x-auto">
            <div class="min-w-[560px] relative flex items-start justify-between">
                <?php /* Background connecting line */ ?>
                <div class="absolute top-4 left-[10%] right-[10%] h-[2px] bg-neutral-800 z-0 pointer-events-none">
                    <?php
                    $doneCount = 0;
                    foreach ($shopeeSteps as $st) {
                        if ($st['done']) $doneCount++;
                    }
                    $progressPct = count($shopeeSteps) > 1 ? min(100, (($doneCount - 1) / (count($shopeeSteps) - 1)) * 100) : 0;
                    if ($isCanceled) $progressPct = 0;
                    ?>
                    <div class="h-full bg-amber-400 transition-all duration-300" style="width: <?= $progressPct ?>%"></div>
                </div>

                <?php foreach ($shopeeSteps as $i => $step): ?>
                    <?php
                    $stepDone = $step['done'] && !$isCanceled;
                    $stepActive = $step['active'] && !$isCanceled;
                    ?>
                    <div class="relative z-10 flex flex-col items-center text-center flex-1 px-1">
                        <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs font-bold transition-all <?=
                            $stepDone
                                ? 'bg-amber-400 border-amber-400 text-black shadow-[0_0_10px_rgba(245,158,11,0.3)]'
                                : ($stepActive
                                    ? 'bg-[#14120e] border-amber-400 text-amber-300 ring-4 ring-amber-400/20'
                                    : 'bg-[#0f0e0c] border-neutral-800 text-neutral-500')
                        ?>">
                            <?php if ($stepDone): ?>
                                <svg class="w-4 h-4 stroke-[2.8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            <?php else: ?>
                                <?= $i + 1 ?>
                            <?php endif ?>
                        </div>
                        <div class="mt-2 text-xs font-semibold <?= $stepDone || $stepActive ? 'text-white' : 'text-neutral-500' ?>">
                            <?= Html::encode($step['title']) ?>
                        </div>
                        <div class="text-[10px] text-neutral-400 mt-0.5 max-w-[100px] leading-tight">
                            <?= Html::encode($step['time']) ?>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </section>

    <?php /* ── ADMIN CONFIRMATION BANNER (If Pending) ───────── */ ?>
    <?php if (
        !$model->admin_confirmed
        && $model->status_pemesanan !== Pemesanan::STATUS_PEMESANAN_DIBATALKAN
    ): ?>
        <section class="rounded-2xl border border-amber-500/25 bg-amber-500/5 p-5 md:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/25 text-amber-400 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-white">
                        <?= $isAdmin ? 'Pesanan Baru Menunggu Konfirmasi' : 'Pesanan Telah Diterima' ?>
                    </h2>
                    <p class="text-xs text-neutral-300 mt-0.5 leading-relaxed">
                        <?= $isAdmin
                            ? 'Silakan periksa detail acara dan jadwal pelanggan sebelum menyetujui pesanan ini.'
                            : 'Tim studio kami sedang memeriksa jadwal dan detail acara. Instruksi pembayaran akan terbuka otomatis setelah disetujui admin.' ?>
                    </p>
                </div>
            </div>
            <?php if ($isAdmin): ?>
                <div class="flex-shrink-0">
                    <?= Html::beginForm(['/pemesanan/confirm', 'id' => $model->id_pemesanan], 'post') ?>
                        <?= Html::submitButton('Setujui & Konfirmasi Pesanan', [
                            'class' => 'px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-black text-xs font-bold transition shadow-md cursor-pointer'
                        ]) ?>
                    <?= Html::endForm() ?>
                </div>
            <?php endif ?>
        </section>
    <?php endif ?>

    <?php /* ── SHOPEE CARD 2: ALAMAT & JADWAL ACARA ───────── */ ?>
    <section class="rounded-2xl border border-neutral-800 bg-[#0e0c08] p-5 md:p-6 shadow-xl space-y-4">
        <div class="flex items-center gap-2.5 text-amber-400 pb-3 border-b border-neutral-800/80">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <h2 class="text-sm font-bold text-white uppercase tracking-wider">
                Lokasi & Jadwal Acara
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <div class="space-y-3">
                <div>
                    <div class="text-[11px] text-neutral-400 uppercase tracking-wider font-medium">Pemesan</div>
                    <div class="text-sm font-bold text-white mt-0.5">
                        <?= Html::encode($model->user?->nama ?? 'Pelanggan') ?>
                        <span class="text-xs text-neutral-400 font-normal ml-1">
                            (<?= Html::encode($model->user?->no_telepon ?? '-') ?>)
                        </span>
                    </div>
                    <div class="text-neutral-400 text-xs mt-0.5"><?= Html::encode($model->user?->email ?? '-') ?></div>
                </div>

                <div>
                    <div class="text-[11px] text-neutral-400 uppercase tracking-wider font-medium">Lokasi / Venue Acara</div>
                    <div class="text-sm font-semibold text-white mt-0.5 leading-snug">
                        <?= Html::encode($model->lokasi_acara) ?>
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                <div>
                    <div class="text-[11px] text-neutral-400 uppercase tracking-wider font-medium">Jadwal Acara</div>
                    <div class="text-sm font-bold text-amber-300 mt-0.5">
                        <?= date('d F Y', strtotime($model->tanggal_acara)) ?>
                    </div>
                    <div class="text-neutral-400 text-xs mt-0.5">
                        Waktu: <strong class="text-white"><?= $model->waktu_mulai ? Html::encode(substr((string)$model->waktu_mulai, 0, 5)) . ' WIB' : 'Menyusul' ?></strong>
                        <?php if (!empty($model->nama_acara)): ?>
                            · Acara: <strong class="text-white"><?= Html::encode($model->nama_acara) ?></strong>
                        <?php endif ?>
                    </div>
                </div>

                <?php if (!empty($model->catatan_acara)): ?>
                    <div>
                        <div class="text-[11px] text-neutral-400 uppercase tracking-wider font-medium">Catatan / Lagu Khusus</div>
                        <div class="text-neutral-300 text-xs mt-0.5 bg-neutral-950 p-2.5 rounded-lg border border-neutral-800/80 leading-relaxed">
                            <?= nl2br(Html::encode($model->catatan_acara)) ?>
                        </div>
                    </div>
                <?php endif ?>
            </div>
        </div>
    </section>

    <?php /* ── SHOPEE CARD 3: RINCIAN PAKET (STORE & ITEM) ─── */ ?>
    <section class="rounded-2xl border border-neutral-800 bg-[#0e0c08] p-5 md:p-6 shadow-xl space-y-4">
        <?php /* Store Header */ ?>
        <div class="flex items-center justify-between pb-3 border-b border-neutral-800/80">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-amber-400 text-black flex items-center justify-center font-bold text-xs">
                    Z
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-sm font-bold text-white">Zora Musik Studio</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-500/30">
                        Official
                    </span>
                </div>
            </div>
            <a href="<?= Url::to(['/paket/index']) ?>" class="text-xs text-neutral-400 hover:text-amber-400 transition-colors">
                Lihat Katalog
            </a>
        </div>

        <?php /* Item Row */ ?>
        <div class="flex flex-col sm:flex-row items-start gap-4 py-1">
            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-xl overflow-hidden bg-neutral-900 border border-neutral-800 flex-shrink-0 flex items-center justify-center">
                <?php if ($gambarUrl): ?>
                    <img src="<?= $gambarUrl ?>" alt="<?= Html::encode($model->paket?->nama_paket) ?>" class="w-full h-full object-cover">
                <?php else: ?>
                    <div class="text-amber-400">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12 0c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                        </svg>
                    </div>
                <?php endif ?>
            </div>

            <div class="flex-1 min-w-0 space-y-1.5">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-1">
                    <h3 class="text-base font-bold text-white leading-snug">
                        <?= Html::encode($model->paket?->nama_paket ?? 'Paket Kustom') ?>
                    </h3>
                    <div class="text-sm sm:text-base font-bold text-amber-300 flex-shrink-0">
                        Rp <?= number_format($total, 0, ',', '.') ?>
                    </div>
                </div>

                <p class="text-xs text-neutral-400 line-clamp-2 leading-relaxed">
                    <?= Html::encode($model->paket?->deskripsi ?? 'Paket hiburan musik profesional Zora Musik.') ?>
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1 text-xs text-neutral-400">
                    <span class="inline-flex items-center gap-1 bg-neutral-900 px-2 py-0.5 rounded border border-neutral-800">
                        Variasi: <strong class="text-neutral-200"><?= $initialPaymentIsFull ? 'Bayar Lunas 100%' : 'Skema DP 50%' ?></strong>
                    </span>
                    <span>Jumlah: <strong class="text-white">1 Paket</strong></span>
                    <span>Metode: <strong class="text-white"><?= $model->metode_pembayaran === 'e_wallet' ? 'E-Wallet' : 'Transfer Bank (BNI)' ?></strong></span>
                </div>
            </div>
        </div>

        <?php /* Subtotal Bottom Bar */ ?>
        <div class="pt-3 border-t border-neutral-800/80 flex items-center justify-between text-xs">
            <span class="text-neutral-400">Total Pesanan (1 Layanan Acara):</span>
            <span class="text-base font-bold text-amber-300">
                Rp <?= number_format($total, 0, ',', '.') ?>
            </span>
        </div>
    </section>

    <?php /* ── SHOPEE CARD 4: PEMBAYARAN & UPLOAD BUKTI ─────── */ ?>
    <?php if (!$isCanceled && $model->admin_confirmed): ?>
        <?php if ($model->status_pemesanan === 'menunggu_dp'): ?>
            <?php $pembayaranAwalDitolak = $firstPayment && $firstPayment->status_verifikasi === 'ditolak'; ?>
            <?php if (!$isAdmin && (!$firstPayment || $pembayaranAwalDitolak)): ?>
                <section class="rounded-2xl border border-amber-500/25 bg-[#0e0c08] p-5 md:p-6 shadow-xl space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-neutral-800">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-amber-400/10 border border-amber-400/25 text-amber-400 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h3"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-white uppercase tracking-wider">
                                    Instruksi Pembayaran <?= $initialPaymentIsFull ? 'Pelunasan' : 'Uang Muka (DP)' ?>
                                </h2>
                                <p class="text-xs text-neutral-400">Selesaikan transfer dan unggah bukti pembayaran di bawah ini</p>
                            </div>
                        </div>
                    </div>

                    <?php if ($showPaymentDeadline): ?>
                        <div class="rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-xs text-neutral-200">
                            <div class="flex items-center justify-between font-semibold">
                                <span class="text-red-300">Batas Waktu Pembayaran</span>
                                <span id="payment-countdown" class="font-mono text-amber-300" data-deadline="<?= (int)$paymentDeadlineTimestamp ?>">
                                    Menghitung...
                                </span>
                            </div>
                            <div class="mt-1 text-neutral-400 text-[11px]">
                                Harap selesaikan pembayaran sebelum <strong class="text-white"><?= date('d M Y, H:i', $paymentDeadlineTimestamp) ?> WIB</strong> agar jadwal tidak hangus.
                            </div>
                        </div>
                    <?php endif ?>

                    <?php if ($pembayaranAwalDitolak): ?>
                        <div class="p-3 rounded-xl bg-red-500/10 border border-red-500/30 text-xs text-red-300">
                            Bukti pembayaran sebelumnya ditolak oleh admin. Silakan periksa mutasi bank Anda dan upload bukti yang valid.
                        </div>
                    <?php endif ?>

                    <?php /* Shopee Bank Transfer Box */ ?>
                    <div class="p-4 rounded-xl bg-gradient-to-br from-amber-500/10 to-amber-500/[0.02] border border-amber-500/25 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-[11px] text-neutral-400 uppercase font-medium">Bank Tujuan</div>
                                <div class="text-base font-bold text-white mt-0.5">Bank BNI (Transfer Online)</div>
                            </div>
                            <span class="px-2.5 py-1 rounded bg-amber-500/15 text-amber-300 text-xs font-bold border border-amber-500/30 font-mono">
                                BNI
                            </span>
                        </div>

                        <div class="pt-2 border-t border-amber-500/15 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <div class="text-[11px] text-neutral-400">Nomor Rekening</div>
                                <div class="text-lg font-mono font-bold text-white tracking-wider mt-0.5">
                                    1548068050
                                </div>
                                <div class="text-neutral-400 text-[11px]">a.n. Henky Wizora</div>
                            </div>
                            <button type="button" onclick="copyText('1548068050', this)"
                                    class="self-start sm:self-center px-3 py-1.5 rounded-lg bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 text-xs font-semibold transition cursor-pointer border border-amber-500/30">
                                Salin No. Rekening
                            </button>
                        </div>

                        <div class="pt-2 border-t border-amber-500/15 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <div class="text-[11px] text-neutral-400">Total Nominal Transfer</div>
                                <div class="text-xl font-bold text-amber-300 mt-0.5">
                                    Rp <?= number_format($initialPaymentIsFull ? $total : $dp, 0, ',', '.') ?>
                                </div>
                            </div>
                            <button type="button" onclick="copyText('<?= (int)($initialPaymentIsFull ? $total : $dp) ?>', this)"
                                    class="self-start sm:self-center px-3 py-1.5 rounded-lg bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 text-xs font-semibold transition cursor-pointer border border-amber-500/30">
                                Salin Nominal
                            </button>
                        </div>
                    </div>

                    <?php /* Upload Proof Form */ ?>
                    <?= Html::beginForm(['/pembayaran/upload', 'id_pemesanan' => $model->id_pemesanan], 'post', ['enctype' => 'multipart/form-data', 'class' => 'space-y-4 pt-1']) ?>
                        <div id="upload-dp-zone" class="border-2 border-dashed border-neutral-700 hover:border-amber-400/80 rounded-xl p-6 text-center cursor-pointer transition-all duration-200 group bg-neutral-950/40">
                            <input type="file" name="Pembayaran[bukti_transfer]" id="file-dp" class="sr-only" accept=".jpg,.jpeg,.png,.pdf" required>
                            <label for="file-dp" id="file-dp-prompt" class="cursor-pointer flex flex-col items-center justify-center gap-2">
                                <span class="w-10 h-10 rounded-full bg-amber-400/10 border border-amber-400/25 text-amber-300 flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                </span>
                                <span class="text-white font-semibold text-sm">Pilih file bukti transfer atau tarik ke sini</span>
                                <span class="text-neutral-400 text-xs">Mendukung format JPG, PNG, atau PDF (maks. 5 MB)</span>
                                <span class="text-xs font-semibold px-3 py-1.5 rounded-lg border border-amber-500/30 text-amber-300 group-hover:bg-amber-500/10 transition mt-1">
                                    Telusuri File
                                </span>
                            </label>
                            <div id="file-dp-name" class="hidden mt-2 p-3 bg-amber-500/10 border border-amber-500/30 rounded-xl text-xs text-amber-300 flex items-center justify-between">
                                <div class="flex items-center gap-2 truncate">
                                    <svg class="w-4 h-4 flex-shrink-0 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span class="file-text font-mono truncate"></span>
                                </div>
                                <span class="text-[11px] text-neutral-400 hover:text-white ml-2 cursor-pointer font-medium" onclick="event.stopPropagation(); document.getElementById('file-dp').click();">Ganti File</span>
                            </div>
                        </div>
                        <button type="submit"
                                class="w-full py-3.5 px-6 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-black text-xs font-bold uppercase tracking-wider rounded-xl transition-all duration-200 cursor-pointer flex items-center justify-center gap-2 shadow-lg shadow-amber-500/10">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            Kirim Bukti Pembayaran <?= $initialPaymentIsFull ? 'Pelunasan' : 'DP' ?>
                        </button>
                    <?= Html::endForm() ?>
                </section>
            <?php elseif (!$isAdmin && $firstPayment && $firstPayment->status_verifikasi === 'menunggu_verifikasi'): ?>
                <section class="rounded-2xl border border-amber-500/25 bg-amber-500/5 p-5 text-center space-y-2">
                    <div class="w-10 h-10 rounded-full bg-amber-500/10 border border-amber-500/25 text-amber-400 flex items-center justify-center mx-auto">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/>
                        </svg>
                    </div>
                    <div class="font-bold text-white text-sm">Bukti Pembayaran Sedang Diverifikasi</div>
                    <p class="text-xs text-neutral-400 max-w-md mx-auto">
                        Bukti transfer Anda telah diterima dan sedang diperiksa oleh admin. Notifikasi dan pembaruan status akan segera muncul.
                    </p>
                </section>
            <?php endif ?>

        <?php elseif ($model->status_pemesanan === 'menunggu_pelunasan' && !$isAdmin): ?>
            <?php $pelTolak = $pelunasanPembayaran && $pelunasanPembayaran->status_verifikasi === 'ditolak'; ?>
            <?php if (!$pelunasanPembayaran || $pelTolak): ?>
                <section class="rounded-2xl border border-purple-500/25 bg-[#0e0c08] p-5 md:p-6 shadow-xl space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-neutral-800">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-purple-400/10 border border-purple-400/25 text-purple-400 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h3"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-white uppercase tracking-wider">
                                    Instruksi Pelunasan (50%)
                                </h2>
                                <p class="text-xs text-neutral-400">DP telah diverifikasi. Silakan selesaikan sisa pembayaran</p>
                            </div>
                        </div>
                    </div>

                    <?php if ($pelTolak): ?>
                        <div class="p-3 rounded-xl bg-red-500/10 border border-red-500/30 text-xs text-red-300">
                            Bukti pelunasan sebelumnya ditolak. Harap periksa dan upload ulang bukti pembayaran yang benar.
                        </div>
                    <?php endif ?>

                    <div class="p-4 rounded-xl bg-gradient-to-br from-purple-500/10 to-purple-500/[0.02] border border-purple-500/25 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-[11px] text-neutral-400 uppercase font-medium">Bank Tujuan</div>
                                <div class="text-base font-bold text-white mt-0.5">Bank BNI (Transfer Online)</div>
                            </div>
                            <span class="px-2.5 py-1 rounded bg-purple-500/15 text-purple-300 text-xs font-bold border border-purple-500/30 font-mono">
                                BNI
                            </span>
                        </div>

                        <div class="pt-2 border-t border-purple-500/15 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <div class="text-[11px] text-neutral-400">Nomor Rekening</div>
                                <div class="text-lg font-mono font-bold text-white tracking-wider mt-0.5">1548068050</div>
                                <div class="text-neutral-400 text-[11px]">a.n. Henky Wizora</div>
                            </div>
                            <button type="button" onclick="copyText('1548068050', this)"
                                    class="self-start sm:self-center px-3 py-1.5 rounded-lg bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 text-xs font-semibold transition cursor-pointer border border-purple-500/30">
                                Salin No. Rekening
                            </button>
                        </div>

                        <div class="pt-2 border-t border-purple-500/15 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <div class="text-[11px] text-neutral-400">Sisa Pelunasan</div>
                                <div class="text-xl font-bold text-purple-300 mt-0.5">
                                    Rp <?= number_format($pelunasan, 0, ',', '.') ?>
                                </div>
                            </div>
                            <button type="button" onclick="copyText('<?= (int)$pelunasan ?>', this)"
                                    class="self-start sm:self-center px-3 py-1.5 rounded-lg bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 text-xs font-semibold transition cursor-pointer border border-purple-500/30">
                                Salin Nominal
                            </button>
                        </div>
                    </div>

                    <?= Html::beginForm(['/pembayaran/upload', 'id_pemesanan' => $model->id_pemesanan], 'post', ['enctype' => 'multipart/form-data', 'class' => 'space-y-4 pt-1']) ?>
                        <div id="upload-pel-zone" class="border-2 border-dashed border-neutral-700 hover:border-purple-400/80 rounded-xl p-6 text-center cursor-pointer transition-all duration-200 group bg-neutral-950/40">
                            <input type="file" name="Pembayaran[bukti_transfer]" id="file-pel" class="sr-only" accept=".jpg,.jpeg,.png,.pdf" required>
                            <label for="file-pel" id="file-pel-prompt" class="cursor-pointer flex flex-col items-center justify-center gap-2">
                                <span class="w-10 h-10 rounded-full bg-purple-400/10 border border-purple-400/25 text-purple-300 flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                </span>
                                <span class="text-white font-semibold text-sm">Pilih file bukti pelunasan atau tarik ke sini</span>
                                <span class="text-neutral-400 text-xs">Mendukung format JPG, PNG, atau PDF (maks. 5 MB)</span>
                                <span class="text-xs font-semibold px-3 py-1.5 rounded-lg border border-purple-500/30 text-purple-300 group-hover:bg-purple-500/10 transition mt-1">
                                    Telusuri File
                                </span>
                            </label>
                            <div id="file-pel-name" class="hidden mt-2 p-3 bg-purple-500/10 border border-purple-500/30 rounded-xl text-xs text-purple-300 flex items-center justify-between">
                                <div class="flex items-center gap-2 truncate">
                                    <svg class="w-4 h-4 flex-shrink-0 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span class="file-text font-mono truncate"></span>
                                </div>
                                <span class="text-[11px] text-neutral-400 hover:text-white ml-2 cursor-pointer font-medium" onclick="event.stopPropagation(); document.getElementById('file-pel').click();">Ganti File</span>
                            </div>
                        </div>
                        <button type="submit"
                                class="w-full py-3.5 px-6 bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-400 hover:to-purple-500 text-white text-xs font-bold uppercase tracking-wider rounded-xl transition-all duration-200 cursor-pointer flex items-center justify-center gap-2 shadow-lg shadow-purple-500/10">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            Kirim Bukti Pelunasan
                        </button>
                    <?= Html::endForm() ?>
                </section>
            <?php elseif ($pelunasanPembayaran && $pelunasanPembayaran->status_verifikasi === 'menunggu_verifikasi'): ?>
                <section class="rounded-2xl border border-purple-500/25 bg-purple-500/5 p-5 text-center space-y-2">
                    <div class="w-10 h-10 rounded-full bg-purple-500/10 border border-purple-500/25 text-purple-400 flex items-center justify-center mx-auto">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/>
                        </svg>
                    </div>
                    <div class="font-bold text-white text-sm">Bukti Pelunasan Sedang Diverifikasi</div>
                    <p class="text-xs text-neutral-400 max-w-md mx-auto">
                        Bukti transfer pelunasan Anda sedang diperiksa oleh tim admin.
                    </p>
                </section>
            <?php endif ?>
        <?php endif ?>
    <?php endif ?>

    <?php /* ── SHOPEE CARD 5: RIWAYAT BUKTI PEMBAYARAN ─────── */ ?>
    <?php
    $semuaPembayaran = Pembayaran::find()
        ->where(['id_pemesanan' => $model->id_pemesanan])
        ->orderBy(['tanggal_bayar' => SORT_ASC])
        ->all();
    ?>
    <?php if (!empty($semuaPembayaran)): ?>
        <section class="rounded-2xl border border-neutral-800 bg-[#0e0c08] p-5 md:p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-neutral-800/80">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider">
                        Riwayat Bukti Pembayaran
                    </h2>
                </div>
                <span class="text-xs text-neutral-400"><?= count($semuaPembayaran) ?> transaksi</span>
            </div>

            <div class="divide-y divide-neutral-800/80">
                <?php foreach ($semuaPembayaran as $bayar): ?>
                    <?php
                    $verifColors = [
                        'menunggu_verifikasi' => 'bg-amber-500/10 text-amber-400 border-amber-500/30',
                        'diterima'            => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30',
                        'ditolak'             => 'bg-red-500/10 text-red-400 border-red-500/30',
                    ];
                    $verifLabels = [
                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
                        'diterima'            => 'Diterima',
                        'ditolak'             => 'Ditolak',
                    ];
                    $vc = $verifColors[$bayar->status_verifikasi] ?? 'bg-neutral-800 text-neutral-400 border-neutral-700';
                    $vl = $verifLabels[$bayar->status_verifikasi] ?? $bayar->status_verifikasi;
                    $fileExt = strtolower((string)pathinfo((string)$bayar->bukti_transfer, PATHINFO_EXTENSION));
                    $isPdf = $fileExt === 'pdf';
                    $hasFile = trim((string)$bayar->bukti_transfer) !== '';
                    $isImage = $hasFile && !$isPdf;
                    $fileNameOnly = basename((string)$bayar->bukti_transfer);
                    $buktiUrl = Url::to(['/pembayaran/bukti', 'id_pembayaran' => $bayar->id_pembayaran]);
                    $directUrl = '';
                    if ($fileNameOnly !== '') {
                        if (is_file(Yii::getAlias('@webroot/uploads/bukti_transfer/' . $fileNameOnly))) {
                            $directUrl = Yii::getAlias('@web/uploads/bukti_transfer/' . rawurlencode($fileNameOnly));
                        } elseif (is_file(Yii::getAlias('@webroot/uploads/' . $fileNameOnly))) {
                            $directUrl = Yii::getAlias('@web/uploads/' . rawurlencode($fileNameOnly));
                        }
                    }
                    $primaryImgUrl = $directUrl !== '' ? $directUrl : $buktiUrl;
                    $fallbackImgUrl = ($directUrl !== '' && $directUrl !== $buktiUrl) ? $buktiUrl : '';
                    $externalUrl = $directUrl !== '' ? $directUrl : $buktiUrl;
                    ?>
                    <div class="py-4 first:pt-0 last:pb-0 flex flex-col md:flex-row md:items-center justify-between gap-3 text-xs">
                        <div class="flex items-start gap-3">
                            <?php if ($isImage): ?>
                                <button type="button"
                                        onclick="openBuktiModal('<?= Html::encode($primaryImgUrl) ?>', 'Bukti <?= Html::encode($bayar->jenis_pembayaran) ?>', '<?= Html::encode($fallbackImgUrl) ?>', '<?= Html::encode($externalUrl) ?>')"
                                        class="shrink-0 w-16 h-16 rounded-lg overflow-hidden border border-neutral-800 bg-neutral-950 hover:border-amber-500/60 transition cursor-pointer relative group"
                                        title="Klik untuk memperbesar bukti pembayaran">
                                    <img src="<?= Html::encode($primaryImgUrl) ?>"
                                         data-fallback="<?= Html::encode($fallbackImgUrl) ?>"
                                         alt="Bukti <?= Html::encode($bayar->jenis_pembayaran) ?>"
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-200"
                                         onerror="if (this.dataset.fallback && this.src !== this.dataset.fallback) { this.src = this.dataset.fallback; this.dataset.fallback = ''; return; } this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                                    <span class="hidden w-full h-full flex items-center justify-center text-[10px] text-neutral-500 text-center px-1">Tidak ada</span>
                                </button>
                            <?php endif ?>
                            <div class="space-y-1 min-w-0">
                                <div class="flex items-center flex-wrap gap-2">
                                    <span class="font-bold text-white text-sm"><?= Html::encode($bayar->jenis_pembayaran) ?></span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border <?= $vc ?>">
                                        <?= $vl ?>
                                    </span>
                                </div>
                                <div class="text-neutral-400 text-xs">
                                    Tanggal: <span class="text-neutral-300"><?= date('d M Y, H:i', strtotime($bayar->tanggal_bayar)) ?> WIB</span>
                                    · Jumlah: <strong class="text-amber-400">Rp <?= number_format((float)$bayar->jumlah_bayar, 0, ',', '.') ?></strong>
                                </div>
                                <?php if (!empty($bayar->catatan_admin)): ?>
                                    <div class="text-[11px] text-neutral-400 bg-neutral-950 px-2.5 py-1.5 rounded border border-neutral-800 mt-1">
                                        Catatan Admin: <?= Html::encode($bayar->catatan_admin) ?>
                                    </div>
                                <?php endif ?>
                            </div>
                        </div>

                        <div class="flex items-center flex-wrap gap-2">
                            <?php if ($isImage): ?>
                                <button type="button"
                                        onclick="openBuktiModal('<?= Html::encode($primaryImgUrl) ?>', 'Bukti <?= Html::encode($bayar->jenis_pembayaran) ?>', '<?= Html::encode($fallbackImgUrl) ?>', '<?= Html::encode($externalUrl) ?>')"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-neutral-900 border border-neutral-800 text-xs font-medium text-amber-300 hover:bg-neutral-800 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Lihat Bukti
                                </button>
                            <?php elseif ($hasFile): ?>
                                <a href="<?= Html::encode($externalUrl) ?>" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-neutral-900 border border-neutral-800 text-xs font-medium text-amber-300 hover:bg-neutral-800 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Lihat Bukti
                                </a>
                            <?php else: ?>
                                <span class="px-3 py-1.5 rounded-lg bg-neutral-950 border border-neutral-800 text-xs text-neutral-500">
                                    Bukti belum tersedia
                                </span>
                            <?php endif ?>

                            <?php if ($isAdmin && $bayar->status_verifikasi === 'menunggu_verifikasi'): ?>
                                <button type="button" onclick="openVerifModal(<?= $bayar->id_pembayaran ?>, 'terima')"
                                        class="px-3 py-1.5 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 hover:bg-emerald-500/25 text-xs font-semibold transition cursor-pointer">
                                    Terima
                                </button>
                                <button type="button" onclick="openVerifModal(<?= $bayar->id_pembayaran ?>, 'tolak')"
                                        class="px-3 py-1.5 rounded-lg bg-red-500/15 border border-red-500/30 text-red-400 hover:bg-red-500/25 text-xs font-semibold transition cursor-pointer">
                                    Tolak
                                </button>
                            <?php endif ?>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        </section>
    <?php endif ?>

    <?php /* ── SHOPEE CARD 6: RINCIAN PEMBAYARAN (RECEIPT) ─── */ ?>
    <section class="rounded-2xl border border-neutral-800 bg-[#0e0c08] p-5 md:p-6 shadow-xl space-y-4">
        <div class="flex items-center gap-2 pb-3 border-b border-neutral-800/80">
            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <rect x="2" y="5" width="20" height="14" rx="2"/>
                <line x1="2" y1="10" x2="22" y2="10"/>
            </svg>
            <h2 class="text-sm font-bold text-white uppercase tracking-wider">
                Rincian Pembayaran
            </h2>
        </div>

        <div class="space-y-2.5 text-xs">
            <div class="flex justify-between items-center text-neutral-300">
                <span>Subtotal Layanan Musik</span>
                <span class="font-medium text-white">Rp <?= number_format($total, 0, ',', '.') ?></span>
            </div>

            <?php if ($initialPaymentIsFull): ?>
                <div class="flex justify-between items-center text-neutral-400">
                    <span class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full <?= ($pelunasanPembayaran && $pelunasanPembayaran->status_verifikasi === 'diterima') ? 'bg-emerald-400' : 'bg-amber-400' ?>"></span>
                        Pembayaran Lunas 100%
                    </span>
                    <span class="font-semibold text-white">Rp <?= number_format($total, 0, ',', '.') ?></span>
                </div>
            <?php else: ?>
                <div class="flex justify-between items-center text-neutral-400">
                    <span class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full <?= ($dpPembayaran && $dpPembayaran->status_verifikasi === 'diterima') ? 'bg-emerald-400' : 'bg-amber-400' ?>"></span>
                        Uang Muka (DP 50%)
                    </span>
                    <span class="font-semibold text-white">Rp <?= number_format($dp, 0, ',', '.') ?></span>
                </div>
                <div class="flex justify-between items-center text-neutral-400">
                    <span class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full <?= ($pelunasanPembayaran && $pelunasanPembayaran->status_verifikasi === 'diterima') ? 'bg-emerald-400' : 'bg-neutral-700' ?>"></span>
                        Pelunasan (50%)
                    </span>
                    <span>Rp <?= number_format($pelunasan, 0, ',', '.') ?></span>
                </div>
            <?php endif ?>

            <?php
            $sisaTagihan = $isLunas ? 0 : ($isDpPaid ? $pelunasan : $total);
            ?>
            <div class="flex justify-between items-center text-neutral-400 border-t border-neutral-800/80 pt-2.5">
                <span>Sisa Tagihan Saat Ini</span>
                <span class="font-bold <?= $sisaTagihan === 0 ? 'text-emerald-400' : 'text-amber-400' ?>">
                    Rp <?= number_format($sisaTagihan, 0, ',', '.') ?>
                </span>
            </div>

            <div class="flex justify-between items-baseline pt-3 border-t border-neutral-800 text-sm">
                <span class="font-bold text-white text-sm sm:text-base">Total Pesanan</span>
                <span class="text-xl sm:text-2xl font-bold text-amber-300">
                    Rp <?= number_format($total, 0, ',', '.') ?>
                </span>
            </div>
        </div>
    </section>

    <?php /* ── SHOPEE CARD 7: METADATA PESANAN & AKSI ──────── */ ?>
    <section class="rounded-2xl border border-neutral-800 bg-[#0e0c08] p-5 md:p-6 shadow-xl space-y-4">
        <div class="space-y-2 text-xs text-neutral-400 border-b border-neutral-800/80 pb-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                <span>Nomor Pesanan</span>
                <div class="flex items-center gap-2">
                    <span class="font-mono font-bold text-white">#<?= str_pad((string)$model->id_pemesanan, 4, '0', STR_PAD_LEFT) ?></span>
                    <button type="button" onclick="copyText('<?= str_pad((string)$model->id_pemesanan, 4, '0', STR_PAD_LEFT) ?>', this)"
                            class="px-2 py-0.5 rounded bg-neutral-900 border border-neutral-800 text-[11px] text-amber-300 hover:text-white transition">
                        Salin
                    </button>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                <span>Waktu Pemesanan</span>
                <span class="text-neutral-300 font-mono"><?= date('d-m-Y H:i:s', strtotime($model->tanggal_pemesanan)) ?> WIB</span>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                <span>Metode Pembayaran</span>
                <span class="text-neutral-300"><?= $model->metode_pembayaran === 'e_wallet' ? 'E-Wallet' : 'Transfer Bank (BNI)' ?></span>
            </div>
        </div>

        <?php /* Action Buttons Bar */ ?>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
            <div class="flex flex-wrap items-center gap-2">
                <?php if ($model->admin_confirmed && !$isCanceled): ?>
                    <a href="<?= Url::to(['/pemesanan/invoice', 'id' => $model->id_pemesanan]) ?>"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-amber-500/30 bg-amber-500/10 text-amber-300 hover:bg-amber-500/20 text-xs font-semibold transition">
                        <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Lihat / Cetak Invoice PDF
                    </a>
                <?php endif ?>

                <?php if ($isAdmin && $model->status_pemesanan === 'lunas'): ?>
                    <?= Html::beginForm(['/pembayaran/selesai', 'id_pemesanan' => $model->id_pemesanan], 'post', ['class' => 'inline']) ?>
                        <button type="submit"
                                onclick="return confirm('Tandai acara ini telah selesai dilaksanakan?')"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-500 text-white text-xs font-bold transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            Tandai Acara Selesai
                        </button>
                    <?= Html::endForm() ?>
                <?php endif ?>
            </div>

            <?php if (
                !$isAdmin
                && !in_array($model->status_pemesanan, [
                    Pemesanan::STATUS_PEMESANAN_DIBATALKAN,
                    Pemesanan::STATUS_PEMESANAN_SELESAI,
                ], true)
            ): ?>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" onclick="openRescheduleModal()"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-amber-500/30 bg-amber-500/10 text-amber-300 hover:bg-amber-500/20 text-xs font-semibold transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                        Ubah Jadwal
                    </button>
                    <?= Html::beginForm(['/pemesanan/cancel', 'id' => $model->id_pemesanan], 'post', ['class' => 'inline']) ?>
                        <button type="submit"
                                onclick="return confirm(<?= Html::encode(json_encode(
                                    $verifiedPaymentTotal > 0
                                        ? 'Batalkan pesanan? Dana terverifikasi Rp ' . number_format($verifiedPaymentTotal, 0, ',', '.')
                                            . '; maksimal 50% (Rp ' . number_format($possibleRefund, 0, ',', '.')
                                            . ') dapat dikembalikan. Pengembalian dana diproses oleh admin.'
                                        : 'Batalkan pesanan? Belum ada pembayaran terverifikasi sehingga tidak ada pengembalian dana.'
                                )) ?>)"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-red-500/30 text-red-400 hover:bg-red-500/10 text-xs font-medium transition cursor-pointer">
                            Batalkan Pesanan
                        </button>
                    <?= Html::endForm() ?>
                </div>
            <?php endif ?>
        </div>
    </section>

    <?php /* ── SHOPEE CARD 8: RATING & REVIEW (IF SELESAI) ─── */ ?>
    <?php if ($model->status_pemesanan === Pemesanan::STATUS_PEMESANAN_SELESAI): ?>

        <?php if ($isAdmin): ?>
            <?php /* ADMIN: lihat rating yang sudah masuk */ ?>
            <section class="rounded-2xl border border-neutral-800 bg-[#0e0c08] p-5 md:p-6 shadow-xl space-y-3">
                <div class="flex items-center gap-2.5 pb-3 border-b border-neutral-800/80">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider">Ulasan Pelanggan</h2>
                </div>
                <?php if ($model->rating !== null): ?>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-0.5">
                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                <svg class="w-5 h-5 <?= $s <= (int)$model->rating ? 'text-amber-400' : 'text-neutral-700' ?>"
                                     fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                            <?php endfor ?>
                        </div>
                        <span class="text-amber-300 font-bold text-sm"><?= (int)$model->rating ?>/5</span>
                        <span class="text-neutral-500 text-xs">oleh <?= Html::encode($model->user?->nama ?? 'Pelanggan') ?></span>
                    </div>
                    <?php if ($model->ulasan): ?>
                        <div class="bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-xs text-neutral-300 leading-relaxed">
                            <?= nl2br(Html::encode($model->ulasan)) ?>
                        </div>
                    <?php else: ?>
                        <p class="text-xs text-neutral-500 italic">Pelanggan tidak menambahkan ulasan tertulis.</p>
                    <?php endif ?>
                <?php else: ?>
                    <div class="text-center py-6 text-neutral-500">
                        <svg class="w-8 h-8 mx-auto mb-2 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        <p class="text-xs">Pelanggan belum memberikan ulasan untuk pesanan ini.</p>
                    </div>
                <?php endif ?>
            </section>

        <?php elseif ($model->rating === null): ?>
            <?php /* PELANGGAN: form beri rating */ ?>
            <section class="rounded-2xl border border-amber-500/20 bg-[#0e0c08] p-5 md:p-6 shadow-xl space-y-5">
                <div class="flex items-center gap-2.5 pb-3 border-b border-neutral-800/80">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                    <div>
                        <h2 class="text-sm font-bold text-white uppercase tracking-wider">Bagaimana Penampilan Kami?</h2>
                        <p class="text-xs text-neutral-400 mt-0.5">Berikan penilaian jujur untuk membantu kami terus berkembang.</p>
                    </div>
                </div>

                <?= Html::beginForm(['/pemesanan/rate', 'id' => $model->id_pemesanan], 'post', ['id' => 'rating-form', 'class' => 'space-y-5']) ?>

                    <?php /* Star Selector */ ?>
                    <div>
                        <div class="text-xs text-neutral-400 uppercase tracking-wider font-medium mb-3">Nilai Penampilan (wajib)</div>
                        <div class="flex items-center gap-1" id="star-rating-row" role="radiogroup" aria-label="Pilih rating">
                            <?php for ($star = 1; $star <= 5; $star++): ?>
                                <label class="star-label cursor-pointer" for="star-<?= $star ?>" title="<?= $star ?> Bintang">
                                    <input type="radio" name="rating" id="star-<?= $star ?>" value="<?= $star ?>"
                                           required class="sr-only" onchange="syncStars(<?= $star ?>)">
                                    <svg id="star-svg-<?= $star ?>"
                                         class="w-9 h-9 transition-all duration-100 text-neutral-700 hover:scale-110"
                                         fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                    </svg>
                                </label>
                            <?php endfor ?>
                            <span id="star-label-text" class="ml-3 text-sm text-neutral-400"></span>
                        </div>
                    </div>

                    <?php /* Ulasan */ ?>
                    <div>
                        <div class="text-xs text-neutral-400 uppercase tracking-wider font-medium mb-2">Ulasan (opsional)</div>
                        <textarea name="ulasan" maxlength="2000" rows="4" id="ulasan-input"
                                  class="w-full px-4 py-3 rounded-xl bg-neutral-950 border border-neutral-800 text-sm text-white placeholder-neutral-600 focus:outline-none focus:border-amber-400/60 transition resize-none leading-relaxed"
                                  placeholder="Ceritakan pengalaman Anda bersama Zora Musik..."></textarea>
                        <div class="text-right text-[11px] text-neutral-600 mt-1">
                            <span id="ulasan-count">0</span>/2000
                        </div>
                    </div>

                    <?php /* Submit */ ?>
                    <button type="submit" id="rating-submit-btn"
                            class="w-full sm:w-auto px-7 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 disabled:opacity-40 disabled:cursor-not-allowed text-black text-xs font-bold uppercase tracking-wider transition-all duration-200 cursor-pointer flex items-center justify-center gap-2 shadow-md shadow-amber-500/10">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Kirim Penilaian
                    </button>

                <?= Html::endForm() ?>
            </section>
            <script>
            (function() {
                const starLabels = ['', 'Sangat Buruk', 'Kurang Memuaskan', 'Cukup Baik', 'Baik', 'Sangat Memuaskan'];
                const svgIds = [1,2,3,4,5];

                function syncStars(selected) {
                    svgIds.forEach(function(n) {
                        const svg = document.getElementById('star-svg-' + n);
                        if (!svg) return;
                        if (n <= selected) {
                            svg.classList.add('text-amber-400');
                            svg.classList.remove('text-neutral-700');
                        } else {
                            svg.classList.remove('text-amber-400');
                            svg.classList.add('text-neutral-700');
                        }
                    });
                    const lbl = document.getElementById('star-label-text');
                    if (lbl) lbl.textContent = starLabels[selected] || '';
                }
                window.syncStars = syncStars;

                // Hover preview
                svgIds.forEach(function(n) {
                    const lbl = document.querySelector('label[for="star-' + n + '"]');
                    if (!lbl) return;
                    lbl.addEventListener('mouseenter', function() {
                        const checkedInput = document.querySelector('input[name="rating"]:checked');
                        const checkedVal = checkedInput ? parseInt(checkedInput.value) : 0;
                        svgIds.forEach(function(k) {
                            const svg = document.getElementById('star-svg-' + k);
                            if (!svg) return;
                            if (k <= n) {
                                svg.classList.add('text-amber-300');
                                svg.classList.remove('text-neutral-700', 'text-amber-400');
                            } else if (k <= checkedVal) {
                                svg.classList.add('text-amber-400');
                                svg.classList.remove('text-neutral-700', 'text-amber-300');
                            } else {
                                svg.classList.add('text-neutral-700');
                                svg.classList.remove('text-amber-400', 'text-amber-300');
                            }
                        });
                    });
                    lbl.addEventListener('mouseleave', function() {
                        const checkedInput = document.querySelector('input[name="rating"]:checked');
                        syncStars(checkedInput ? parseInt(checkedInput.value) : 0);
                    });
                });

                // Ulasan counter
                const ulasanInput = document.getElementById('ulasan-input');
                const ulasanCount = document.getElementById('ulasan-count');
                if (ulasanInput && ulasanCount) {
                    ulasanInput.addEventListener('input', function() {
                        ulasanCount.textContent = this.value.length;
                    });
                }
            })();
            </script>

        <?php else: ?>
            <?php /* PELANGGAN: tampilkan rating yang sudah dikirim */ ?>
            <section class="rounded-2xl border border-neutral-800 bg-[#0e0c08] p-5 md:p-6 shadow-xl space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-neutral-800/80">
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                    <div>
                        <h2 class="text-sm font-bold text-white uppercase tracking-wider">Penilaian Anda</h2>
                        <p class="text-xs text-neutral-400 mt-0.5">Terima kasih sudah memberikan ulasan.</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-0.5">
                        <?php for ($s = 1; $s <= 5; $s++): ?>
                            <svg class="w-6 h-6 <?= $s <= (int)$model->rating ? 'text-amber-400' : 'text-neutral-700' ?>"
                                 fill="currentColor" viewBox="0 0 24 24">
                                <path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                        <?php endfor ?>
                    </div>
                    <span class="text-amber-300 font-bold text-sm"><?= (int)$model->rating ?>/5</span>
                </div>
                <?php if ($model->ulasan): ?>
                    <div class="bg-neutral-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-neutral-300 leading-relaxed">
                        <?= nl2br(Html::encode($model->ulasan)) ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-neutral-500 italic">Anda tidak menambahkan ulasan tertulis.</p>
                <?php endif ?>
            </section>
        <?php endif ?>

    <?php endif ?>

</div>

<?php /* ── RESCHEDULE MODAL (PELANGGAN) ──────────────────────── */ ?>
<?php if (
    !$isAdmin
    && !in_array($model->status_pemesanan, [
        Pemesanan::STATUS_PEMESANAN_DIBATALKAN,
        Pemesanan::STATUS_PEMESANAN_SELESAI,
    ], true)
): ?>
<div id="rescheduleModal" style="z-index: 1100;" class="fixed inset-0 hidden items-center justify-center bg-black/70 backdrop-blur-sm">
    <div class="relative z-10 bg-[#0e0c08] border border-neutral-800 rounded-2xl p-6 w-full max-w-md mx-4 shadow-2xl">
        <h3 class="text-sm font-bold text-white mb-1 uppercase tracking-wider">Ubah Jadwal &amp; Lokasi Acara</h3>
        <p class="text-xs text-neutral-400 mb-4">Tanggal baru akan divalidasi ketersediaan kuotanya secara otomatis.</p>
        <?= Html::beginForm(['/pemesanan/reschedule', 'id' => $model->id_pemesanan], 'post', ['id' => 'rescheduleForm', 'class' => 'space-y-3']) ?>
            <div>
                <label class="block text-xs text-neutral-300 uppercase tracking-wider mb-1 font-medium" for="resch-date">Tanggal Acara Baru</label>
                <input type="date" id="resch-date" name="tanggal_acara" required min="<?= date('Y-m-d') ?>"
                       value="<?= Html::encode($model->tanggal_acara) ?>"
                       class="w-full px-3 py-2 bg-neutral-950 border border-neutral-800 rounded-xl text-white text-xs focus:outline-none focus:border-amber-400 transition">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-neutral-300 uppercase tracking-wider mb-1 font-medium" for="resch-time">Waktu Mulai</label>
                    <input type="time" id="resch-time" name="waktu_mulai" required
                           value="<?= Html::encode(substr((string)$model->waktu_mulai, 0, 5)) ?>"
                           class="w-full px-3 py-2 bg-neutral-950 border border-neutral-800 rounded-xl text-white text-xs focus:outline-none focus:border-amber-400 transition">
                </div>
                <div>
                    <label class="block text-xs text-neutral-300 uppercase tracking-wider mb-1 font-medium" for="resch-durasi">Durasi (Jam)</label>
                    <input type="number" id="resch-durasi" name="durasi_jam" required min="1" max="24"
                           value="<?= (int)($model->durasi_jam ?? 3) ?>"
                           class="w-full px-3 py-2 bg-neutral-950 border border-neutral-800 rounded-xl text-white text-xs focus:outline-none focus:border-amber-400 transition">
                </div>
            </div>
            <div>
                <label class="block text-xs text-neutral-300 uppercase tracking-wider mb-1 font-medium" for="resch-lokasi">Lokasi / Venue Acara</label>
                <textarea id="resch-lokasi" name="lokasi_acara" rows="2" required
                          class="w-full px-3 py-2 bg-neutral-950 border border-neutral-800 rounded-xl text-white text-xs focus:outline-none focus:border-amber-400 transition resize-none"><?= Html::encode($model->lokasi_acara) ?></textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        id="rescheduleSubmitBtn"
                        class="relative z-10 pointer-events-auto flex-1 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-black text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                    Simpan Perubahan
                </button>
                <button type="button" onclick="closeRescheduleModal()"
                        class="relative z-10 pointer-events-auto px-4 py-2.5 rounded-xl bg-neutral-800 text-neutral-300 hover:bg-neutral-700 text-xs transition cursor-pointer">
                    Batal
                </button>
            </div>
        <?= Html::endForm() ?>
    </div>
</div>
<script>
function openRescheduleModal() {
    const m = document.getElementById('rescheduleModal');
    if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
}
function closeRescheduleModal() {
    const m = document.getElementById('rescheduleModal');
    if (m) { m.classList.add('hidden'); m.classList.remove('flex'); }
}
document.getElementById('rescheduleModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeRescheduleModal();
});
</script>
<?php endif ?>

<?php /* ── MODAL PREVIEW BUKTI PEMBAYARAN ───────────────────── */ ?>
<div id="buktiPreviewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/85 backdrop-blur-sm p-3 sm:p-4">
    <div class="bg-neutral-900 border border-neutral-800 rounded-2xl max-w-2xl w-full p-4 sm:p-5 shadow-2xl space-y-4">
        <div class="flex items-center justify-between gap-3">
            <h3 id="buktiPreviewTitle" class="text-sm sm:text-base font-bold text-white truncate">Bukti Pembayaran</h3>
            <div class="flex items-center gap-2 shrink-0">
                <a id="buktiPreviewExternal" href="#" target="_blank"
                   class="px-3 py-1.5 rounded-lg bg-neutral-800 hover:bg-neutral-700 text-xs font-medium text-amber-300 transition">
                    Buka di Tab Baru
                </a>
                <button type="button" onclick="closeBuktiModal()"
                        class="w-8 h-8 rounded-lg bg-neutral-800 hover:bg-neutral-700 text-neutral-300 hover:text-white flex items-center justify-center cursor-pointer transition"
                        aria-label="Tutup preview">
                    ✕
                </button>
            </div>
        </div>
        <div class="rounded-xl bg-neutral-950 border border-neutral-800 p-2 flex items-center justify-center min-h-[220px] max-h-[75vh] overflow-auto">
            <img id="buktiPreviewImg" src="" alt="Bukti Pembayaran"
                 class="max-w-full max-h-[70vh] object-contain rounded-lg"
                 onerror="this.classList.add('hidden'); document.getElementById('buktiPreviewError').classList.remove('hidden');">
            <div id="buktiPreviewError" class="hidden text-center py-8 px-4 space-y-2">
                <p class="text-sm font-semibold text-red-400">Gambar bukti pembayaran gagal dimuat.</p>
                <p class="text-xs text-neutral-400">Pastikan file bukti tersedia di server atau coba buka di tab baru.</p>
            </div>
        </div>
    </div>
</div>

<?php /* ── ADMIN VERIF MODAL ─────────────────────────────────── */ ?>
<?php if ($isAdmin): ?>
<div id="verifModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm">
    <div class="bg-[#0e0c08] border border-neutral-800 rounded-2xl p-6 w-full max-w-md mx-4 shadow-2xl">
        <h3 class="text-sm font-bold text-white mb-4 uppercase tracking-wider" id="modal-title">Verifikasi Pembayaran</h3>
        <?= Html::beginForm('', 'post', ['id' => 'verifForm']) ?>
            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>
            <input type="hidden" name="aksi" id="modal-aksi" value="">
            <div class="mb-4">
                <label class="block text-xs text-neutral-400 uppercase tracking-wider mb-2 font-medium">Catatan Admin (opsional)</label>
                <textarea name="catatan_admin" rows="3"
                          class="w-full px-3 py-2 bg-neutral-950 border border-neutral-800 rounded-xl text-white text-xs focus:outline-none focus:border-amber-400 transition resize-none"
                          placeholder="Masukkan catatan untuk pelanggan..."></textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" id="modal-submit-btn"
                        class="flex-1 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all duration-200 cursor-pointer">
                    Konfirmasi
                </button>
                <button type="button" onclick="closeVerifModal()"
                        class="px-4 py-2.5 rounded-xl bg-neutral-800 text-neutral-300 hover:bg-neutral-700 text-xs transition cursor-pointer">
                    Batal
                </button>
            </div>
        <?= Html::endForm() ?>
    </div>
</div>
<?php endif ?>

<script>
// Copy Text Helper
function copyText(text, btn) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(() => {
            const original = btn.textContent;
            btn.textContent = 'Tersalin!';
            btn.classList.add('bg-emerald-500/20', 'text-emerald-300', 'border-emerald-500/30');
            setTimeout(() => {
                btn.textContent = original;
                btn.classList.remove('bg-emerald-500/20', 'text-emerald-300', 'border-emerald-500/30');
            }, 2000);
        });
    }
}

// File upload preview & drag-drop
function setupFilePreview(inputId, nameId, promptId) {
    const input = document.getElementById(inputId);
    const nameEl = document.getElementById(nameId);
    const promptEl = document.getElementById(promptId);
    if (!input || !nameEl) return;
    input.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            const sizeStr = file.size > 1048576 
                ? (file.size / 1048576).toFixed(1) + ' MB' 
                : (file.size / 1024).toFixed(0) + ' KB';
            const textEl = nameEl.querySelector('.file-text');
            if (textEl) {
                textEl.textContent = file.name + ' (' + sizeStr + ')';
            } else {
                nameEl.textContent = file.name + ' (' + sizeStr + ')';
            }
            nameEl.classList.remove('hidden');
            if (promptEl) promptEl.classList.add('hidden');
        }
    });
}
setupFilePreview('file-dp', 'file-dp-name', 'file-dp-prompt');
setupFilePreview('file-pel', 'file-pel-name', 'file-pel-prompt');

// Drag and drop for upload zones
['upload-dp-zone', 'upload-pel-zone'].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    ['dragenter', 'dragover'].forEach(evt => {
        el.addEventListener(evt, e => {
            e.preventDefault();
            el.classList.add('border-amber-400', 'bg-amber-400/5');
        });
    });
    ['dragleave', 'drop'].forEach(evt => {
        el.addEventListener(evt, e => {
            e.preventDefault();
            el.classList.remove('border-amber-400', 'bg-amber-400/5');
        });
    });
    el.addEventListener('drop', e => {
        const fileInput = el.querySelector('input[type="file"]');
        if (e.dataTransfer && e.dataTransfer.files.length && fileInput) {
            fileInput.files = e.dataTransfer.files;
            fileInput.dispatchEvent(new Event('change'));
        }
    });
});

// Admin verif modal
let currentPaymentId = null;
function openVerifModal(id, aksi) {
    currentPaymentId = id;
    const modal = document.getElementById('verifModal');
    const form = document.getElementById('verifForm');
    const aksiInput = document.getElementById('modal-aksi');
    const title = document.getElementById('modal-title');
    const btn = document.getElementById('modal-submit-btn');

    form.action = '/index.php?r=pembayaran/verifikasi&id_pembayaran=' + id;
    aksiInput.value = aksi;

    if (aksi === 'terima') {
        title.textContent = 'Terima Pembayaran';
        btn.className = 'flex-1 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all duration-200 cursor-pointer bg-emerald-600 hover:bg-emerald-500 text-white';
        btn.textContent = 'Terima Pembayaran';
    } else {
        title.textContent = 'Tolak Pembayaran';
        btn.className = 'flex-1 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition-all duration-200 cursor-pointer bg-red-600 hover:bg-red-500 text-white';
        btn.textContent = 'Tolak Pembayaran';
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeVerifModal() {
    const modal = document.getElementById('verifModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
document.getElementById('verifModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeVerifModal();
});

// Preview bukti modal
function openBuktiModal(url, title, fallbackUrl, externalUrl) {
    const modal = document.getElementById('buktiPreviewModal');
    const img = document.getElementById('buktiPreviewImg');
    const err = document.getElementById('buktiPreviewError');
    const heading = document.getElementById('buktiPreviewTitle');
    const extLink = document.getElementById('buktiPreviewExternal');
    if (!modal || !img) return;

    heading.textContent = title || 'Bukti Pembayaran';
    extLink.href = externalUrl || url;
    err.classList.add('hidden');
    img.classList.remove('hidden');
    img.onerror = function() {
        if (fallbackUrl && img.src !== fallbackUrl) {
            const next = fallbackUrl;
            fallbackUrl = '';
            img.src = next;
            return;
        }
        img.classList.add('hidden');
        err.classList.remove('hidden');
    };
    img.src = url;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeBuktiModal() {
    const modal = document.getElementById('buktiPreviewModal');
    const img = document.getElementById('buktiPreviewImg');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    if (img) img.src = '';
}
document.getElementById('buktiPreviewModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeBuktiModal();
});

// Countdown
const paymentCountdown = document.getElementById('payment-countdown');
if (paymentCountdown) {
    const deadline = Number(paymentCountdown.dataset.deadline) * 1000;
    const updatePaymentCountdown = () => {
        const remainingSeconds = Math.max(0, Math.floor((deadline - Date.now()) / 1000));
        if (remainingSeconds === 0) {
            paymentCountdown.textContent = 'Waktu pembayaran telah habis.';
            window.setTimeout(() => window.location.reload(), 3000);
            return false;
        }

        const hours = String(Math.floor(remainingSeconds / 3600)).padStart(2, '0');
        const minutes = String(Math.floor((remainingSeconds % 3600) / 60)).padStart(2, '0');
        const seconds = String(remainingSeconds % 60).padStart(2, '0');
        paymentCountdown.textContent = `Sisa Waktu: ${hours}:${minutes}:${seconds}`;
        return true;
    };

    if (updatePaymentCountdown()) {
        const countdownInterval = window.setInterval(() => {
            if (!updatePaymentCountdown()) window.clearInterval(countdownInterval);
        }, 1000);
    }
}
</script>
