<?php

use app\widgets\Icon;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\PaketSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Paket Musik — Zora Musik';

$user = Yii::$app->user;
$isAdmin = !$user->isGuest && $user->identity->isAdmin();
$models = $dataProvider->getModels();
$activeCount = count(array_filter($models, static fn($paket) => (bool)$paket->is_active));
?>
<div class="paket-index">
    <header class="catalog-heading">
        <div class="catalog-heading-copy">
            <span class="catalog-eyebrow">Pilihan musik terbaik untuk setiap momen</span>
            <h1>Pilih paket musik yang paling pas buat acaramu.</h1>
            <p>
                Mau suasana syahdu atau panggung yang meriah? Cek paket lengkapnya di bawah ini dan pilih yang paling cocok dengan konsep acaramu.
            </p>
        </div>
        <div class="catalog-heading-actions">
            <span class="catalog-count"><?= $activeCount ?> paket siap dipesan</span>
            <?php if ($isAdmin): ?>
                <a href="<?= Url::to(['create']) ?>" class="catalog-add-button">
                    Tambah paket <?= Icon::svg('plus', 'zora-btn-icon') ?>
                </a>
            <?php endif ?>
        </div>
    </header>

    <?php if (!empty($models)): ?>
        <div class="catalog-grid">
            <?php
            $fallbackPhotos = [
                'paket-zora-band-1.jpg',
                'paket-zora-band-2.jpg',
                'paket-zora-band-3.jpg',
            ];
            $emptyIdx = 0;
            ?>
            <?php foreach ($models as $paket): ?>
                <?php
                $isActive = (bool)$paket->is_active;
                $namaLower = strtolower((string)$paket->nama_paket);

                if (str_contains($namaLower, 'soundsystem')) {
                    $packageIcon = 'speaker';
                    $packageCategory = 'Tata suara';
                    $recommendBadge = 'Dukungan Audio';
                } elseif (strcasecmp((string)$paket->nama_paket, 'KIM') === 0) {
                    $packageIcon = 'party';
                    $packageCategory = 'Hiburan';
                    $recommendBadge = 'Seru & Interaktif';
                } elseif (str_contains($namaLower, 'acoustic')) {
                    $packageIcon = 'guitar';
                    $packageCategory = 'Akustik';
                    $recommendBadge = 'Cocok untuk Acara Akrab';
                } elseif (str_contains($namaLower, 'orgen')) {
                    $packageIcon = 'piano';
                    $packageCategory = 'Orgen';
                    $recommendBadge = 'Favorit Keluarga';
                } else {
                    $packageIcon = 'mic';
                    $packageCategory = 'Band panggung';
                    $recommendBadge = 'Paling Laris';
                }

                $items = preg_split('/\R+/', trim((string)$paket->deskripsi), -1, PREG_SPLIT_NO_EMPTY) ?: [];

                $gambarUrl = null;
                if (!empty($paket->gambar)) {
                    if (file_exists(Yii::getAlias('@webroot/images/paket/' . $paket->gambar))) {
                        $gambarUrl = Yii::getAlias('@web/images/paket/' . $paket->gambar);
                    } elseif (file_exists(Yii::getAlias('@webroot/images/' . $paket->gambar))) {
                        $gambarUrl = Yii::getAlias('@web/images/' . $paket->gambar);
                    } elseif (file_exists(Yii::getAlias('@webroot/uploads/' . $paket->gambar))) {
                        $gambarUrl = Yii::getAlias('@web/uploads/' . $paket->gambar);
                    }
                }
                if ($gambarUrl === null) {
                    $fallbackFile = $fallbackPhotos[$emptyIdx % count($fallbackPhotos)];
                    $emptyIdx++;
                    if (file_exists(Yii::getAlias('@webroot/uploads/' . $fallbackFile))) {
                        $gambarUrl = Yii::getAlias('@web/uploads/' . $fallbackFile);
                    }
                }
                ?>
                <article class="catalog-card<?= $isActive ? '' : ' catalog-card-archived' ?>">
                    <div class="catalog-card-media">
                        <?php if ($gambarUrl): ?>
                            <img src="<?= $gambarUrl ?>"
                                 alt="<?= Html::encode($paket->nama_paket) ?>"
                                 class="catalog-card-img"
                                 loading="lazy">
                            <div class="catalog-card-overlay"></div>
                            <span class="absolute bottom-2.5 left-3 z-10 text-[10px] font-medium text-neutral-200/90 bg-black/55 px-2 py-0.5 rounded-md backdrop-blur-sm">
                                Dokumentasi <?= Html::encode($packageCategory) ?> · Zora Musik
                            </span>
                        <?php else: ?>
                            <div class="catalog-card-art" aria-hidden="true">
                                <span class="catalog-card-art-icon"><?= Icon::svg($packageIcon, 'zora-catalog-icon') ?></span>
                                <span class="catalog-card-art-note">Zora Musik</span>
                            </div>
                        <?php endif ?>

                        <div class="catalog-card-floating-badge flex items-center gap-1.5 flex-wrap">
                            <span class="catalog-category"><?= Html::encode($packageCategory) ?></span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-black">
                                <?= Html::encode($recommendBadge) ?>
                            </span>
                            <?php if (!$isActive): ?>
                                <span class="catalog-archived-label">Arsip</span>
                            <?php endif ?>
                        </div>
                    </div>

                    <div class="catalog-card-body">
                        <h2>
                            <a href="<?= Url::to(['view', 'id_paket' => $paket->id_paket]) ?>" class="catalog-card-title-link">
                                <?= Html::encode($paket->nama_paket) ?>
                            </a>
                        </h2>
                        <?php $pkgRating = $packageRatings[$paket->id_paket] ?? null; ?>
                        <?php if ($pkgRating): ?>
                            <div class="mt-1 mb-2 inline-flex items-center gap-1.5 text-xs font-semibold text-amber-300">
                                <span aria-hidden="true">★</span>
                                <span><?= number_format((float)$pkgRating['avg'], 1) ?></span>
                                <span class="text-neutral-400 font-normal">(<?= (int)$pkgRating['count'] ?> ulasan)</span>
                            </div>
                        <?php endif ?>
                        <div class="catalog-price">
                            <span>Rp <?= number_format((float)$paket->harga, 0, ',', '.') ?></span>
                            <small>/ acara</small>
                        </div>

                        <div class="catalog-includes-label">Di dalam paket</div>
                        <?php if ($items): ?>
                            <ul class="catalog-includes">
                                <?php foreach ($items as $item): ?>
                                    <li>
                                        <span class="catalog-check" aria-hidden="true"><?= Icon::svg('check', 'zora-check-icon') ?></span>
                                        <span><?= Html::encode($item) ?></span>
                                    </li>
                                <?php endforeach ?>
                            </ul>
                        <?php else: ?>
                            <p class="catalog-no-details">Detail paket bisa ditanyakan ke tim Zora Musik.</p>
                        <?php endif ?>
                    </div>

                    <div class="catalog-card-actions">
                        <?php if ($isActive && !$isAdmin): ?>
                            <a href="<?= Url::to(['/pemesanan/create', 'id_paket' => $paket->id_paket]) ?>" class="catalog-book-button catalog-book-button-full">
                                Pilih paket
                            </a>
                        <?php endif ?>
                    </div>

                    <?php if ($isAdmin): ?>
                        <div class="catalog-admin-actions">
                            <a href="<?= Url::to(['update', 'id_paket' => $paket->id_paket]) ?>"><?= Icon::svg('edit', 'zora-inline-icon') ?> Edit</a>
                            <a href="<?= Url::to(['delete', 'id_paket' => $paket->id_paket]) ?>"
                               data-method="post"
                               data-confirm="Hapus paket ini?"><?= Icon::svg('trash', 'zora-inline-icon') ?> Hapus</a>
                        </div>
                    <?php endif ?>
                </article>
            <?php endforeach ?>
        </div>
    <?php else: ?>
        <div class="catalog-empty">
            <div class="catalog-empty-icon" aria-hidden="true"><?= Icon::svg('music', 'zora-icon-lg') ?></div>
            <h2>Paketnya belum tersedia</h2>
            <p>Coba cek lagi nanti, atau hubungi tim Zora Musik untuk menanyakan pilihan lain.</p>
        </div>
    <?php endif ?>

    <section class="mt-10 pt-8 border-t border-neutral-800/80" aria-label="Kalender Ketersediaan Jadwal">
        <div class="rounded-2xl border border-neutral-800 bg-[#100e0a] p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <div>
                    <div class="catalog-eyebrow">JADWAL ACARA</div>
                    <h2 class="text-lg sm:text-xl font-bold text-white mt-1">Kalender Ketersediaan Jadwal</h2>
                    <p class="text-xs text-neutral-400 mt-1">Cek tanggal yang masih tersedia, terbatas, atau sudah penuh sebelum memesan.</p>
                </div>
                <div class="flex items-center gap-2 self-start sm:self-auto">
                    <button type="button" id="cal-prev-btn"
                            class="w-9 h-9 rounded-xl border border-neutral-800 bg-neutral-950 text-amber-300 hover:bg-neutral-900 flex items-center justify-center cursor-pointer transition"
                            aria-label="Bulan sebelumnya">‹</button>
                    <span id="cal-month-label" class="min-w-[140px] text-center text-sm font-semibold text-white"></span>
                    <button type="button" id="cal-next-btn"
                            class="w-9 h-9 rounded-xl border border-neutral-800 bg-neutral-950 text-amber-300 hover:bg-neutral-900 flex items-center justify-center cursor-pointer transition"
                            aria-label="Bulan berikutnya">›</button>
                </div>
            </div>

            <div class="grid grid-cols-7 gap-1.5 sm:gap-2 text-center text-[11px] font-semibold text-neutral-400 mb-2">
                <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
            </div>
            <div id="public-cal-grid" class="grid grid-cols-7 gap-1.5 sm:gap-2"></div>

            <div class="mt-4 pt-4 border-t border-neutral-800/70 flex flex-wrap items-center justify-between gap-3 text-xs">
                <div class="flex flex-wrap items-center gap-4 text-neutral-300">
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-500/25 border border-emerald-500/50 inline-block"></span> Tersedia</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-amber-500/25 border border-amber-500/50 inline-block"></span> Terbatas (1 slot)</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-red-500/25 border border-red-500/50 inline-block"></span> Penuh / Tutup</span>
                </div>
                <span id="public-cal-status" class="text-neutral-400"></span>
            </div>
        </div>
    </section>
</div>
<script>
(function() {
    const grid = document.getElementById('public-cal-grid');
    const monthLabel = document.getElementById('cal-month-label');
    const statusText = document.getElementById('public-cal-status');
    const prevBtn = document.getElementById('cal-prev-btn');
    const nextBtn = document.getElementById('cal-next-btn');
    if (!grid || !monthLabel) return;

    const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const apiBase = '<?= Url::to(['/paket/calendar-availability']) ?>';
    const bookingUrl = '<?= Url::to(['/pemesanan/create']) ?>';
    const isAdmin = <?= $isAdmin ? 'true' : 'false' ?>;

    const now = new Date();
    const todayStr = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
    let curYear = now.getFullYear();
    let curMonth = now.getMonth() + 1;

    async function loadMonth(y, m) {
        monthLabel.textContent = monthNames[m - 1] + ' ' + y;
        grid.innerHTML = '<div class="col-span-7 py-6 text-center text-xs text-neutral-500">Memuat jadwal...</div>';
        let data = {};
        try {
            const sep = apiBase.includes('?') ? '&' : '?';
            const res = await fetch(apiBase + sep + 'year=' + y + '&month=' + m);
            if (res.ok) data = await res.json();
        } catch (e) {}

        const firstDay = new Date(y, m - 1, 1).getDay();
        const daysInMonth = new Date(y, m, 0).getDate();
        let html = '';

        for (let i = 0; i < firstDay; i++) {
            html += '<div class="h-9 sm:h-11 rounded-lg bg-neutral-950/30"></div>';
        }

        for (let d = 1; d <= daysInMonth; d++) {
            const dateStr = y + '-' + String(m).padStart(2, '0') + '-' + String(d).padStart(2, '0');
            const count = Number(data[dateStr] || 0);
            const isPast = dateStr < todayStr;
            let cls = 'bg-emerald-500/10 border-emerald-500/30 text-emerald-200 hover:bg-emerald-500/20 cursor-pointer';
            let label = 'Tersedia';

            if (isPast) {
                cls = 'bg-neutral-950/60 border-neutral-900 text-neutral-600 cursor-default';
                label = 'Sudah lewat';
            } else if (count >= 2) {
                cls = 'bg-red-500/15 border-red-500/40 text-red-300 cursor-not-allowed';
                label = 'Penuh / Tutup';
            } else if (count === 1) {
                cls = 'bg-amber-500/15 border-amber-500/40 text-amber-200 hover:bg-amber-500/25 cursor-pointer';
                label = 'Terbatas (1 slot tersisa)';
            }

            html += `<button type="button" data-date="${dateStr}" data-available="${(!isPast && count < 2) ? '1' : '0'}" data-label="${label}"
                class="h-9 sm:h-11 rounded-lg border text-xs sm:text-sm font-semibold flex items-center justify-center transition ${cls}"
                title="${dateStr} — ${label}">${d}</button>`;
        }
        grid.innerHTML = html;

        grid.querySelectorAll('button[data-date]').forEach(btn => {
            btn.addEventListener('click', () => {
                const dt = btn.dataset.date;
                const avail = btn.dataset.available === '1';
                const lbl = btn.dataset.label;
                if (!avail || isAdmin) {
                    statusText.textContent = dt + ': ' + lbl;
                    return;
                }
                const sep = bookingUrl.includes('?') ? '&' : '?';
                statusText.innerHTML = `${dt}: <strong class="text-emerald-300">${lbl}</strong> · <a href="${bookingUrl}${sep}tanggal=${dt}" class="text-amber-300 underline">Pesan tanggal ini</a>`;
            });
        });
    }

    prevBtn?.addEventListener('click', () => {
        curMonth--;
        if (curMonth < 1) { curMonth = 12; curYear--; }
        loadMonth(curYear, curMonth);
    });
    nextBtn?.addEventListener('click', () => {
        curMonth++;
        if (curMonth > 12) { curMonth = 1; curYear++; }
        loadMonth(curYear, curMonth);
    });

    loadMonth(curYear, curMonth);
})();
</script>
