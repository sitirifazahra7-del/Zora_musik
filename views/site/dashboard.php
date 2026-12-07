<?php

/** @var yii\web\View $this */
/** @var app\models\User $user */
/** @var bool $isAdmin */
/** @var int $totalOrders */
/** @var int $pendingOrders */
/** @var int $upcomingOrders */
/** @var app\models\Pemesanan[] $recentOrders */
/** @var int|null $packageCount */
/** @var int|null $customerCount */
/** @var float|null $activeOrderValue */

use app\models\Pemesanan;
use app\widgets\Icon;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = ($isAdmin ? 'Dashboard Admin' : 'Dashboard Saya') . ' — Zora Musik';

$statusLabels = [
    Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP => 'Menunggu DP',
    Pemesanan::STATUS_PEMESANAN_DP_DITERIMA => 'DP diterima',
    Pemesanan::STATUS_PEMESANAN_MENUNGGU_PELUNASAN => 'Menunggu pelunasan',
    Pemesanan::STATUS_PEMESANAN_LUNAS => 'Lunas',
    Pemesanan::STATUS_PEMESANAN_SELESAI => 'Selesai',
    Pemesanan::STATUS_PEMESANAN_DIBATALKAN => 'Dibatalkan',
];
$statusClasses = [
    Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP => 'dashboard-badge-pending',
    Pemesanan::STATUS_PEMESANAN_DP_DITERIMA => 'dashboard-badge-progress',
    Pemesanan::STATUS_PEMESANAN_MENUNGGU_PELUNASAN => 'dashboard-badge-pending',
    Pemesanan::STATUS_PEMESANAN_LUNAS => 'dashboard-badge-done',
    Pemesanan::STATUS_PEMESANAN_SELESAI => 'dashboard-badge-done',
    Pemesanan::STATUS_PEMESANAN_DIBATALKAN => 'dashboard-badge-cancelled',
];

?>

<div class="dashboard-shell">
    <?= $this->render('_dashboard_sidebar', compact('user', 'isAdmin', 'pendingOrders')) ?>

    <main class="dashboard-content">
        <header class="dashboard-heading">
            <div>
                <?php if ($isAdmin): ?>
                    <div class="dashboard-eyebrow">PANEL ADMIN</div>
                <?php endif ?>
                <h1><?= $isAdmin ? 'Dashboard' : 'Hai, ' . Html::encode($user->nama) . '!' ?></h1>
                <?php if ($isAdmin): ?>
                    <p>Pantau aktivitas reservasi Zora Musik dari satu tempat.</p>
                <?php endif ?>
            </div>
            <?php if ($isAdmin): ?>
                <a href="<?= Url::to(['/pemesanan/index']) ?>" class="dashboard-primary-action">
                    Lihat semua pesanan <?= Icon::svg('arrow-right', 'dashboard-inline-icon') ?>
                </a>
            <?php endif ?>
        </header>

        <section class="dashboard-stats" aria-label="Ringkasan aktivitas">
            <article class="dashboard-stat-card">
                <div class="dashboard-stat-icon"><?= Icon::svg('music', 'dashboard-inline-icon') ?></div>
                <div class="dashboard-stat-label"><?= $isAdmin ? 'Total reservasi' : 'Total pesanan' ?></div>
                <div class="dashboard-stat-value"><?= number_format($totalOrders, 0, ',', '.') ?></div>
                <div class="dashboard-stat-note"><?= $isAdmin ? 'Semua pesanan masuk' : 'Pesanan yang pernah dibuat' ?></div>
            </article>
            <article class="dashboard-stat-card dashboard-stat-highlight">
                <div class="dashboard-stat-icon"><?= Icon::svg('clock', 'dashboard-inline-icon') ?></div>
                <div class="dashboard-stat-label"><?= $isAdmin ? 'Perlu perhatian' : 'Menunggu proses' ?></div>
                <div class="dashboard-stat-value"><?= number_format($pendingOrders, 0, ',', '.') ?></div>
                <div class="dashboard-stat-note"><?= $isAdmin ? 'Menunggu pembayaran atau pelunasan' : 'Kami sedang menunggu pembayaranmu' ?></div>
            </article>
            <article class="dashboard-stat-card">
                <div class="dashboard-stat-icon"><?= Icon::svg('sparkle', 'dashboard-inline-icon') ?></div>
                <div class="dashboard-stat-label">Acara mendatang</div>
                <div class="dashboard-stat-value"><?= number_format($upcomingOrders, 0, ',', '.') ?></div>
                <div class="dashboard-stat-note">Jadwal hari ini dan selanjutnya</div>
            </article>
            <?php if ($isAdmin): ?>
                <article class="dashboard-stat-card">
                    <div class="dashboard-stat-icon"><?= Icon::svg('users', 'dashboard-inline-icon') ?></div>
                    <div class="dashboard-stat-label">Paket & pelanggan</div>
                    <div class="dashboard-stat-value"><?= number_format($packageCount, 0, ',', '.') ?><span class="dashboard-stat-divider">/</span><?= number_format($customerCount, 0, ',', '.') ?></div>
                    <div class="dashboard-stat-note">Paket tersedia / pelanggan terdaftar</div>
                </article>
            <?php endif ?>
        </section>

        <?php if ($isAdmin): ?>
            <section class="dashboard-value-card dashboard-value-card--admin">
                <div>
                    <div class="dashboard-eyebrow">TOTAL RESERVASI AKTIF</div>
                    <div class="dashboard-value-amount">Rp <?= number_format($activeOrderValue, 0, ',', '.') ?></div>
                    <p>Total pesanan aktif, tidak termasuk pesanan yang dibatalkan.</p>
                </div>
                <div class="dashboard-value-actions">
                    <select id="dashboard-export-status"
                            aria-label="Filter status ekspor laporan"
                            class="dashboard-value-action bg-[#14110c] text-[#e6d7a5] cursor-pointer">
                        <option value="">Semua status</option>
                        <option value="menunggu_konfirmasi">Menunggu konfirmasi</option>
                        <option value="menunggu_dp">Menunggu DP</option>
                        <option value="dp_diterima">DP diterima</option>
                        <option value="menunggu_pelunasan">Menunggu pelunasan</option>
                        <option value="belum_lunas">Belum lunas</option>
                        <option value="lunas">Lunas</option>
                        <option value="selesai">Selesai</option>
                        <option value="dibatalkan">Batal</option>
                    </select>
                    <input type="date"
                           id="dashboard-export-start"
                           aria-label="Dari tanggal"
                           title="Dari tanggal"
                           class="dashboard-value-action bg-[#14110c] text-[#e6d7a5]">
                    <input type="date"
                           id="dashboard-export-end"
                           aria-label="Sampai tanggal"
                           title="Sampai tanggal"
                           class="dashboard-value-action bg-[#14110c] text-[#e6d7a5]">
                    <a id="dashboard-export-csv"
                       data-base-url="<?= Html::encode(Url::to(['/pemesanan/export-csv'])) ?>"
                       href="<?= Url::to(['/pemesanan/export-csv']) ?>"
                       class="dashboard-value-action">Ekspor laporan CSV</a>
                    <a id="dashboard-export-pdf"
                       data-base-url="<?= Html::encode(Url::to(['/pemesanan/export-pdf'])) ?>"
                       href="<?= Url::to(['/pemesanan/export-pdf']) ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="dashboard-value-action">Ekspor laporan PDF</a>
                    <a href="<?= Url::to(['/pemesanan/manage-dates']) ?>" class="dashboard-value-action">Kelola tanggal</a>
                </div>
            </section>
            <script>
            (function() {
                const select = document.getElementById('dashboard-export-status');
                const startInput = document.getElementById('dashboard-export-start');
                const endInput = document.getElementById('dashboard-export-end');
                const csvLink = document.getElementById('dashboard-export-csv');
                const pdfLink = document.getElementById('dashboard-export-pdf');
                if (!select || !csvLink || !pdfLink) return;

                const updateLinks = () => {
                    const params = [];
                    if (select.value) params.push('status=' + encodeURIComponent(select.value));
                    if (startInput && startInput.value) params.push('start_date=' + encodeURIComponent(startInput.value));
                    if (endInput && endInput.value) params.push('end_date=' + encodeURIComponent(endInput.value));

                    [csvLink, pdfLink].forEach((link) => {
                        const base = link.dataset.baseUrl || link.getAttribute('href');
                        const sep = base.includes('?') ? '&' : '?';
                        link.href = params.length ? (base + sep + params.join('&')) : base;
                    });
                };

                select.addEventListener('change', updateLinks);
                startInput?.addEventListener('change', updateLinks);
                endInput?.addEventListener('change', updateLinks);
            })();
            </script>

            <?php if (!empty($monthlyChart)): ?>
                <?php
                $maxRevenue = 1.0;
                foreach ($monthlyChart as $mc) {
                    if ($mc['revenue'] > $maxRevenue) {
                        $maxRevenue = (float)$mc['revenue'];
                    }
                }
                ?>
                <section class="rounded-2xl border border-neutral-800 bg-[#100e0a] p-5 sm:p-6 mb-6" aria-label="Grafik Pesanan dan Pemasukan Bulanan">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                        <div>
                            <div class="dashboard-eyebrow">STATISTIK 6 BULAN TERAKHIR</div>
                            <h2 class="text-base sm:text-lg font-bold text-white mt-0.5">Grafik Pesanan &amp; Pemasukan Bulanan</h2>
                        </div>
                        <span class="text-xs text-neutral-400">Tidak termasuk pesanan dibatalkan</span>
                    </div>
                    <div class="grid grid-cols-3 sm:grid-cols-6 gap-3 items-end">
                        <?php foreach ($monthlyChart as $mc): ?>
                            <?php
                            $pct = $mc['revenue'] > 0 ? max(10, (int)round(($mc['revenue'] / $maxRevenue) * 100)) : 4;
                            ?>
                            <div class="flex flex-col items-center text-center gap-1.5">
                                <div class="text-[11px] font-semibold text-amber-300">
                                    <?= $mc['count'] ?> psn
                                </div>
                                <div class="w-full h-28 bg-neutral-950 border border-neutral-800/80 rounded-xl p-1.5 flex items-end justify-center"
                                     title="<?= Html::encode($mc['label']) ?>: <?= $mc['count'] ?> pesanan (Rp <?= number_format((float)$mc['revenue'], 0, ',', '.') ?>)">
                                    <div class="w-full rounded-lg bg-gradient-to-t from-amber-600/80 to-amber-300/90 transition-all duration-300"
                                         style="height: <?= $pct ?>%;"></div>
                                </div>
                                <div class="text-[11px] font-medium text-neutral-300"><?= Html::encode($mc['label']) ?></div>
                                <div class="text-[10px] text-neutral-400">Rp <?= number_format((float)$mc['revenue'] / 1000000, 1, ',', '.') ?> jt</div>
                            </div>
                        <?php endforeach ?>
                    </div>
                </section>
            <?php endif ?>
        <?php endif ?>

        <section class="dashboard-orders">
            <div class="dashboard-section-heading">
                <div>
                    <div class="dashboard-eyebrow"><?= $isAdmin ? 'AKTIVITAS TERBARU' : 'PERJALANAN MUSIKMU' ?></div>
                    <h2><?= $isAdmin ? 'Pesanan terbaru' : 'Pesanan terbaru kamu' ?></h2>
                </div>
                <a href="<?= Url::to(['/pemesanan/index']) ?>" class="dashboard-text-link">
                    Lihat semua <?= Icon::svg('arrow-right', 'dashboard-inline-icon') ?>
                </a>
            </div>

            <?php if ($recentOrders === []): ?>
                <div class="dashboard-empty">
                    <div class="dashboard-empty-icon" aria-hidden="true"><?= Icon::svg('music', 'dashboard-inline-icon') ?></div>
                    <h3><?= $isAdmin ? 'Belum ada pesanan masuk' : 'Belum ada cerita musik di sini' ?></h3>
                    <p><?= $isAdmin
                        ? 'Pesanan baru akan muncul di sini setelah pelanggan membuat reservasi.'
                        : 'Mulai rencanakan acaramu dan temukan paket musik yang cocok.' ?></p>
                    <?php if (!$isAdmin): ?>
                        <a href="<?= Url::to(['/pemesanan/create']) ?>" class="dashboard-primary-action">Pesan layanan pertama</a>
                    <?php endif ?>
                </div>
            <?php else: ?>
                <div class="dashboard-order-list">
                    <?php foreach ($recentOrders as $order): ?>
                        <?php
                        $status = $order->status_pemesanan;
                        $statusClass = $statusClasses[$status] ?? 'dashboard-badge-progress';
                        $statusLabel = !$order->admin_confirmed
                            ? 'Menunggu konfirmasi admin'
                            : ($status === Pemesanan::STATUS_PEMESANAN_MENUNGGU_DP && $order->jenis_pembayaran_awal === 'Lunas'
                                ? 'Menunggu pembayaran penuh'
                                : ($statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status))));
                        ?>
                        <div class="dashboard-order-row">
                            <a href="<?= Url::to(['/pemesanan/view', 'id' => $order->id_pemesanan]) ?>" class="dashboard-order-main">
                            <div class="dashboard-order-date">
                                <span><?= Html::encode(Yii::$app->formatter->asDate($order->tanggal_acara, 'd')) ?></span>
                                <small><?= Html::encode(Yii::$app->formatter->asDate($order->tanggal_acara, 'MMM')) ?></small>
                            </div>
                            <div class="dashboard-order-details">
                                <div class="dashboard-order-title">
                                    <?= Html::encode($order->nama_acara ?: ($order->paket?->nama_paket ?? 'Pesanan musik')) ?>
                                </div>
                                <div class="dashboard-order-meta">
                                    <?= Html::encode($order->paket?->nama_paket ?? 'Paket tidak tersedia') ?>
                                    <?php if ($isAdmin): ?> · <?= Html::encode($order->user?->nama ?? 'Pelanggan') ?><?php endif ?>
                                </div>
                            </div>
                            <span class="dashboard-order-arrow" aria-hidden="true"><?= Icon::svg('arrow-right', 'dashboard-inline-icon') ?></span>
                            </a>
                            <span class="dashboard-order-status <?= Html::encode($statusClass) ?>"><?= Html::encode($statusLabel) ?></span>
                            <?php if (!$isAdmin && $order->admin_confirmed): ?>
                                <a href="<?= Url::to(['/pemesanan/invoice', 'id' => $order->id_pemesanan]) ?>"
                                   class="dashboard-invoice-link">Invoice</a>
                            <?php endif ?>
                        </div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        </section>
    </main>
</div>
