<?php

/** @var yii\web\View $this */
/** @var app\models\Pemesanan[] $pemesananList */
/** @var bool $isAdmin */
/** @var string $statusFilter */
/** @var int $pendingOrders */

use app\widgets\Icon;
use yii\helpers\Html;
use yii\helpers\Url;

$dashboardUser = Yii::$app->user->identity;
$this->title = $isAdmin ? 'Kelola Pemesanan — Zora Admin' : 'Pesanan Saya — Zora Musik';

$statusColors = [
    'menunggu_dp'        => ['badge' => 'bg-amber-500/10 text-amber-400 border-amber-500/30',     'dot' => 'bg-amber-400'],
    'dp_diterima'        => ['badge' => 'bg-blue-500/10 text-blue-400 border-blue-500/30',        'dot' => 'bg-blue-400'],
    'menunggu_pelunasan' => ['badge' => 'bg-purple-500/10 text-purple-400 border-purple-500/30',  'dot' => 'bg-purple-400'],
    'lunas'              => ['badge' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30','dot' => 'bg-emerald-400'],
    'selesai'            => ['badge' => 'bg-teal-500/10 text-teal-400 border-teal-500/30',        'dot' => 'bg-teal-400'],
    'dibatalkan'         => ['badge' => 'bg-red-500/10 text-red-400 border-red-500/30',           'dot' => 'bg-red-400'],
];

$statusLabels = [
    'menunggu_dp'        => 'Menunggu DP',
    'dp_diterima'        => 'DP Terverifikasi',
    'menunggu_pelunasan' => 'Menunggu Pelunasan',
    'lunas'              => 'Lunas & Terjadwal',
    'selesai'            => 'Selesai',
    'dibatalkan'         => 'Dibatalkan',
];

// Flash messages
foreach (['success', 'warning', 'error', 'info'] as $type) {
    if (Yii::$app->session->hasFlash($type)) {
        $fc = ['success'=>'border-emerald-500/30 bg-emerald-500/10 text-emerald-300','warning'=>'border-amber-500/30 bg-amber-500/10 text-amber-300','error'=>'border-red-500/30 bg-red-500/10 text-red-300','info'=>'border-blue-500/30 bg-blue-500/10 text-blue-300'];
        echo '<div class="mb-6 px-4 py-3 rounded-xl border text-sm ' . $fc[$type] . '">' . Html::encode(Yii::$app->session->getFlash($type)) . '</div>';
    }
}
?>

<div class="dashboard-shell">
    <?= $this->render('@app/views/site/_dashboard_sidebar', [
        'user' => $dashboardUser,
        'isAdmin' => $isAdmin,
        'pendingOrders' => $pendingOrders,
    ]) ?>
    <main class="dashboard-content">

<div class="pemesanan-index<?= $isAdmin ? ' pemesanan-index--dashboard' : '' ?> pb-24 px-2 md:px-0">

    <?php /* ── PAGE HEADER ─────────────────────────────────── */ ?>
    <div class="pemesanan-page-heading flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 pb-7 border-b border-neutral-900">
        <div>
            <div class="text-xs text-amber-300 font-medium mb-2">
                <?= $isAdmin ? 'Ruang admin' : 'Semua ceritamu bersama Zora' ?>
            </div>
            <h1 class="text-3xl md:text-4xl font-serif text-white tracking-tight">
                <?= $isAdmin ? 'Kelola Pemesanan' : 'Pesanan Saya' ?>
            </h1>
            <p class="text-neutral-400 text-sm mt-2 font-light max-w-lg">
                <?= $isAdmin
                    ? 'Lihat pesanan yang masuk dan bantu pelanggan menyiapkan acara mereka.'
                    : 'Pantau jadwal, status pesanan, dan invoice-mu di sini.' ?>
            </p>
        </div>
        <?php if (!$isAdmin): ?>
            <a href="<?= Url::to(['create']) ?>"
               class="order-create-button inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-black text-sm font-semibold transition-all duration-200 self-start md:self-auto">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Buat pesanan
            </a>
        <?php endif ?>
    </div>

    <?php if ($isAdmin): ?>
        <div class="mb-6 flex flex-col lg:flex-row lg:flex-wrap lg:items-end justify-between gap-3 sm:gap-4">
            <form method="get" action="<?= Url::to(['/pemesanan/index']) ?>" class="w-full lg:w-auto flex flex-wrap items-end gap-2.5 sm:gap-3">
                <input type="hidden" name="r" value="pemesanan/index">
                <label class="block w-full sm:w-auto text-xs font-semibold text-neutral-300">
                    Filter status
                    <select name="status" onchange="this.form.submit()" class="mt-2 block w-full sm:w-auto sm:min-w-48 rounded-xl border border-neutral-800 bg-[#0a0a0f] px-4 py-2.5 sm:py-3 text-sm text-white">
                        <option value="">Semua status</option>
                        <option value="menunggu_konfirmasi" <?= $statusFilter === 'menunggu_konfirmasi' ? 'selected' : '' ?>>Menunggu konfirmasi</option>
                        <option value="menunggu_dp" <?= $statusFilter === 'menunggu_dp' ? 'selected' : '' ?>>Menunggu DP</option>
                        <option value="dp_diterima" <?= $statusFilter === 'dp_diterima' ? 'selected' : '' ?>>DP diterima</option>
                        <option value="menunggu_pelunasan" <?= $statusFilter === 'menunggu_pelunasan' ? 'selected' : '' ?>>Menunggu pelunasan</option>
                        <option value="belum_lunas" <?= $statusFilter === 'belum_lunas' ? 'selected' : '' ?>>Belum lunas</option>
                        <option value="lunas" <?= $statusFilter === 'lunas' ? 'selected' : '' ?>>Lunas</option>
                        <option value="selesai" <?= $statusFilter === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        <option value="dibatalkan" <?= $statusFilter === 'dibatalkan' ? 'selected' : '' ?>>Batal</option>
                    </select>
                </label>
                <label class="block w-[calc(50%-0.35rem)] sm:w-auto text-xs font-semibold text-neutral-300">
                    Dari tanggal
                    <input type="date" id="index-export-start" class="mt-2 block w-full sm:w-auto rounded-xl border border-neutral-800 bg-[#0a0a0f] px-3 py-2.5 sm:py-3 text-xs sm:text-sm text-white">
                </label>
                <label class="block w-[calc(50%-0.35rem)] sm:w-auto text-xs font-semibold text-neutral-300">
                    Sampai tanggal
                    <input type="date" id="index-export-end" class="mt-2 block w-full sm:w-auto rounded-xl border border-neutral-800 bg-[#0a0a0f] px-3 py-2.5 sm:py-3 text-xs sm:text-sm text-white">
                </label>
            </form>
            <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2 sm:gap-2.5 w-full lg:w-auto">
                <a id="index-export-csv"
                   data-base-url="<?= Html::encode(Url::to(['/pemesanan/export-csv', 'status' => $statusFilter])) ?>"
                   href="<?= Url::to(['/pemesanan/export-csv', 'status' => $statusFilter]) ?>"
                   class="text-center rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-3 sm:px-5 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold text-emerald-300 transition hover:bg-emerald-500/20">
                    Ekspor laporan CSV
                </a>
                <a id="index-export-pdf"
                   data-base-url="<?= Html::encode(Url::to(['/pemesanan/export-pdf', 'status' => $statusFilter])) ?>"
                   href="<?= Url::to(['/pemesanan/export-pdf', 'status' => $statusFilter]) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="text-center rounded-xl border border-amber-500/30 bg-amber-500/10 px-3 sm:px-5 py-2.5 sm:py-3 text-xs sm:text-sm font-semibold text-amber-300 transition hover:bg-amber-500/20">
                    Ekspor laporan PDF
                </a>
            </div>
        </div>
        <script>
        (function() {
            const startInput = document.getElementById('index-export-start');
            const endInput = document.getElementById('index-export-end');
            const csvLink = document.getElementById('index-export-csv');
            const pdfLink = document.getElementById('index-export-pdf');
            if (!startInput || !endInput || !csvLink || !pdfLink) return;

            const syncLinks = () => {
                [csvLink, pdfLink].forEach((link) => {
                    const base = link.dataset.baseUrl || link.getAttribute('href');
                    const params = [];
                    if (startInput.value) params.push('start_date=' + encodeURIComponent(startInput.value));
                    if (endInput.value) params.push('end_date=' + encodeURIComponent(endInput.value));
                    const sep = base.includes('?') ? '&' : '?';
                    link.href = params.length ? (base + sep + params.join('&')) : base;
                });
            };
            startInput.addEventListener('change', syncLinks);
            endInput.addEventListener('change', syncLinks);
        })();
        </script>
    <?php else: ?>
        <?php
        $filterTabs = [
            ''                    => 'Semua status',
            'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
            'menunggu_dp'         => 'Menunggu DP',
            'dp_diterima'         => 'DP Diterima',
            'menunggu_pelunasan'  => 'Menunggu Pelunasan',
            'belum_lunas'         => 'Belum Lunas',
            'lunas'               => 'Lunas',
            'selesai'             => 'Selesai',
            'dibatalkan'          => 'Batal',
        ];
        ?>
        <div class="mb-6">
            <form method="get" action="<?= Url::to(['/pemesanan/index']) ?>" class="w-full sm:w-auto flex flex-wrap items-end gap-3">
                <input type="hidden" name="r" value="pemesanan/index">
                <label class="block w-full sm:w-auto text-xs font-semibold text-neutral-300">
                    Filter status
                    <select name="status" onchange="this.form.submit()" class="mt-2 block w-full sm:w-auto sm:min-w-52 rounded-xl border border-neutral-800 bg-[#0a0a0f] px-4 py-2.5 sm:py-3 text-sm text-white">
                        <?php foreach ($filterTabs as $val => $label): ?>
                            <option value="<?= Html::encode($val) ?>" <?= $statusFilter === $val ? 'selected' : '' ?>>
                                <?= Html::encode($label) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </label>
            </form>
        </div>
    <?php endif ?>

    <?php if (!empty($pemesananList)): ?>

        <?php /* ── STATS BAR (Admin) ──────────────────────── */ ?>
        <?php if ($isAdmin): ?>
        <?php
        $stats = [];
        foreach ($pemesananList as $p) {
            $s = $p->status_pemesanan;
            $stats[$s] = ($stats[$s] ?? 0) + 1;
        }
        $totalRevenue = array_sum(array_map(fn($p) => (float)$p->total_biaya, $pemesananList));
        ?>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="p-4 bg-[#0a0a0f] border border-neutral-900 rounded-xl text-center">
                <div class="text-2xl font-black text-white"><?= count($pemesananList) ?></div>
                <div class="text-[10px] font-mono text-neutral-500 uppercase tracking-wider mt-1">Total Pesanan</div>
            </div>
            <div class="p-4 bg-[#0a0a0f] border border-amber-500/20 rounded-xl text-center">
                <div class="text-2xl font-black text-amber-400"><?= ($stats['menunggu_dp'] ?? 0) + ($stats['menunggu_pelunasan'] ?? 0) ?></div>
                <div class="text-[10px] font-mono text-neutral-500 uppercase tracking-wider mt-1">Perlu Aksi</div>
            </div>
            <div class="p-4 bg-[#0a0a0f] border border-emerald-500/20 rounded-xl text-center">
                <div class="text-2xl font-black text-emerald-400"><?= ($stats['lunas'] ?? 0) + ($stats['selesai'] ?? 0) ?></div>
                <div class="text-[10px] font-mono text-neutral-500 uppercase tracking-wider mt-1">Lunas</div>
            </div>
            <div class="p-4 bg-[#0a0a0f] border border-neutral-900 rounded-xl text-center">
                <div class="text-sm font-black text-amber-400">Rp <?= number_format($totalRevenue/1000000, 1) ?>Jt</div>
                <div class="text-[10px] font-mono text-neutral-500 uppercase tracking-wider mt-1">Total</div>
            </div>
        </div>
        <?php endif ?>

        <?php /* ── ORDERS LIST ─────────────────────────────── */ ?>
        <?php if ($isAdmin): ?>
        <?php /* ADMIN: TABLE VIEW */ ?>
        <div class="bg-[#0a0a0f] border border-neutral-900 rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-neutral-950 border-b border-neutral-900 text-neutral-500 font-mono uppercase tracking-widest text-[10px]">
                        <tr>
                            <th class="py-4 px-5"># ID</th>
                            <th class="py-4 px-5">Klien</th>
                            <th class="py-4 px-5">Paket</th>
                            <th class="py-4 px-5">Tanggal Acara</th>
                            <th class="py-4 px-5">Venue</th>
                            <th class="py-4 px-5">Total</th>
                            <th class="py-4 px-5">Status</th>
                            <th class="py-4 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-900 text-neutral-300">
                        <?php foreach ($pemesananList as $pesanan): ?>
                            <?php
                            $sc = $statusColors[$pesanan->status_pemesanan] ?? ['badge'=>'bg-neutral-800 text-neutral-300 border-neutral-700','dot'=>'bg-neutral-500'];
                            $sl = !$pesanan->admin_confirmed
                                ? 'Menunggu Konfirmasi Admin'
                                : ($pesanan->status_pemesanan === 'menunggu_dp' && $pesanan->jenis_pembayaran_awal === 'Lunas'
                                    ? 'Menunggu Pembayaran Penuh'
                                    : ($statusLabels[$pesanan->status_pemesanan] ?? ucfirst((string)$pesanan->status_pemesanan)));
                            $isUrgent = !$pesanan->admin_confirmed || in_array($pesanan->status_pemesanan, ['menunggu_dp', 'menunggu_pelunasan']);
                            ?>
                            <tr class="hover:bg-neutral-900/40 transition group <?= $isUrgent ? 'border-l-2 border-l-amber-500/40' : '' ?>">
                                <td class="py-4 px-5 font-mono font-bold text-white">
                                    #<?= str_pad((string)$pesanan->id_pemesanan, 4, '0', STR_PAD_LEFT) ?>
                                </td>
                                <td class="py-4 px-5">
                                    <div class="font-bold text-white"><?= Html::encode($pesanan->user?->nama ?? '-') ?></div>
                                    <div class="text-[11px] text-neutral-500"><?= Html::encode($pesanan->user?->no_telepon ?? '') ?></div>
                                </td>
                                <td class="py-4 px-5 font-medium text-neutral-200"><?= Html::encode($pesanan->paket?->nama_paket ?? 'Kustom') ?></td>
                                <td class="py-4 px-5">
                                    <div class="font-bold text-neutral-200 whitespace-nowrap"><?= date('d M Y', strtotime($pesanan->tanggal_acara)) ?></div>
                                    <div class="text-[11px] text-neutral-500"><?= date('l', strtotime($pesanan->tanggal_acara)) ?></div>
                                </td>
                                <td class="py-4 px-5 max-w-[160px] truncate text-neutral-400"><?= Html::encode($pesanan->lokasi_acara) ?></td>
                                <td class="py-4 px-5 font-bold text-amber-400 whitespace-nowrap">
                                    Rp <?= number_format((float)$pesanan->total_biaya, 0, ',', '.') ?>
                                </td>
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border <?= $sc['badge'] ?>">
                                        <span class="w-1.5 h-1.5 rounded-full <?= $sc['dot'] ?> <?= $isUrgent ? 'animate-pulse' : '' ?>"></span>
                                        <?= $sl ?>
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-right">
                                    <div class="pemesanan-admin-actions">
                                    <?php if (!$pesanan->admin_confirmed): ?>
                                        <?= Html::beginForm(['/pemesanan/confirm', 'id' => $pesanan->id_pemesanan], 'post') ?>
                                            <?= Html::submitButton('Konfirmasi', ['class' => 'inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-black text-[11px] font-bold transition']) ?>
                                        <?= Html::endForm() ?>
                                    <?php endif ?>
                                    <a href="<?= Url::to(['view', 'id' => $pesanan->id_pemesanan]) ?>"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-neutral-900 hover:bg-neutral-800 border border-neutral-800 text-amber-400 text-[11px] font-mono font-bold transition">
                                        Detail <?= Icon::svg('arrow-right', 'zora-inline-icon') ?>
                                    </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php else: ?>
        <?php /* PELANGGAN: CARD VIEW */ ?>
        <div class="pemesanan-order-list">
            <?php foreach ($pemesananList as $pesanan): ?>
                <?php
                $sc = $statusColors[$pesanan->status_pemesanan] ?? ['badge'=>'bg-neutral-800 text-neutral-300 border-neutral-700','dot'=>'bg-neutral-500'];
                $sl = !$pesanan->admin_confirmed
                    ? 'Menunggu Konfirmasi Admin'
                    : ($pesanan->status_pemesanan === 'menunggu_dp' && $pesanan->jenis_pembayaran_awal === 'Lunas'
                        ? 'Menunggu Pembayaran Penuh'
                        : ($statusLabels[$pesanan->status_pemesanan] ?? ucfirst((string)$pesanan->status_pemesanan)));
                $isUrgent = !$pesanan->admin_confirmed || in_array($pesanan->status_pemesanan, ['menunggu_dp', 'menunggu_pelunasan']);
                $total = (float)$pesanan->total_biaya;
                ?>
                <article class="order-card<?= $isUrgent ? ' order-card-needs-attention' : '' ?>">
                    <a href="<?= Url::to(['view', 'id' => $pesanan->id_pemesanan]) ?>" class="order-card-main">
                        <div class="order-card-mark" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 18V5l12-2v13"></path>
                                <circle cx="6" cy="18" r="3"></circle>
                                <circle cx="18" cy="16" r="3"></circle>
                            </svg>
                        </div>
                        <div class="order-card-info">
                            <div class="order-card-topline">
                                <span class="order-card-id">
                                    Pesanan #<?= str_pad((string)$pesanan->id_pemesanan, 4, '0', STR_PAD_LEFT) ?>
                                </span>
                                <span class="order-card-status <?= $sc['badge'] ?>">
                                    <span class="w-1.5 h-1.5 rounded-full <?= $sc['dot'] ?>"></span>
                                    <?= $sl ?>
                                </span>
                            </div>
                            <h2 class="order-card-title"><?= Html::encode($pesanan->paket?->nama_paket ?? 'Paket Kustom') ?></h2>
                            <?php if (!empty($pesanan->nama_acara)): ?>
                                <div class="order-card-event"><?= Html::encode($pesanan->nama_acara) ?></div>
                            <?php endif ?>
                            <div class="order-card-meta">
                                <span>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 10h18"></path>
                                    </svg>
                                    <?= date('d M Y', strtotime($pesanan->tanggal_acara)) ?>
                                </span>
                                <span>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"></path><circle cx="12" cy="10" r="2.5"></circle>
                                    </svg>
                                    <?= Html::encode(mb_strimwidth($pesanan->lokasi_acara, 0, 34, '...')) ?>
                                </span>
                            </div>
                        </div>
                        <div class="order-card-summary">
                            <div class="order-card-price-label">Total pesanan</div>
                            <div class="order-card-price">Rp <?= number_format($total, 0, ',', '.') ?></div>
                            <?php if (!$pesanan->admin_confirmed): ?>
                                <div class="order-card-payment-note">Menunggu konfirmasi admin</div>
                            <?php elseif ($pesanan->status_pemesanan === 'menunggu_dp'): ?>
                                <div class="order-card-payment-note">
                                    <?= $pesanan->jenis_pembayaran_awal === 'Lunas' ? 'Menunggu pembayaran penuh' : 'Menunggu pembayaran DP' ?>
                                </div>
                            <?php elseif ($pesanan->status_pemesanan === 'menunggu_pelunasan'): ?>
                                <div class="order-card-payment-note">Menunggu pelunasan</div>
                            <?php endif ?>
                            <span class="order-card-detail">Lihat detail <?= Icon::svg('arrow-right', 'zora-inline-icon') ?></span>
                        </div>
                    </a>
                    <?php if ($pesanan->admin_confirmed): ?>
                        <div class="order-card-footer">
                            <span>Pesanan dibuat <?= date('d M Y', strtotime($pesanan->tanggal_pemesanan)) ?></span>
                            <a href="<?= Url::to(['/pemesanan/invoice', 'id' => $pesanan->id_pemesanan]) ?>" class="order-card-invoice">
                                Lihat invoice <?= Icon::svg('arrow-up-right', 'zora-inline-icon') ?>
                            </a>
                        </div>
                    <?php endif ?>
                </article>
            <?php endforeach ?>
        </div>
        <?php endif ?>

    <?php else: ?>
        <?php /* ── EMPTY STATE ────────────────────────────── */ ?>
        <div class="order-empty-state text-center py-20 max-w-sm mx-auto">
            <div class="order-empty-mark mx-auto mb-5" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 18V5l12-2v13"></path>
                    <circle cx="6" cy="18" r="3"></circle>
                    <circle cx="18" cy="16" r="3"></circle>
                </svg>
            </div>
            <h3 class="text-2xl font-serif text-white mb-2">
                <?= $isAdmin ? 'Belum ada pesanan' : 'Belum ada pesanan, nih' ?>
            </h3>
            <p class="text-neutral-400 text-sm mb-7 leading-relaxed">
                <?= $isAdmin
                    ? 'Pesanan baru dari pelanggan akan muncul di halaman ini.'
                    : 'Kalau sudah siap, pilih paket musik yang cocok untuk acara spesialmu.' ?>
            </p>
            <?php if (!$isAdmin): ?>
                <a href="<?= Url::to(['create']) ?>"
                   class="order-create-button inline-flex items-center gap-2 px-6 py-3 bg-amber-500 hover:bg-amber-400 text-black text-sm font-semibold transition-all duration-200 rounded-xl">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Pilih paket musik
                </a>
            <?php endif ?>
        </div>
    <?php endif ?>

</div>
    </main>
</div>
