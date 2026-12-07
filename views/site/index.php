<?php

/** @var yii\web\View $this */
/** @var app\models\Pemesanan[] $reviews */
/** @var float $avgRating */
/** @var int $totalReviews */

use app\widgets\Icon;
use yii\helpers\Html;
use yii\helpers\Url;

$reviews = $reviews ?? [];
$avgRating = $avgRating ?? 0.0;
$totalReviews = $totalReviews ?? 0;

$this->title = 'Zora Musik — Hiburan Musik Langsung & Produksi Akustik';
$this->params['fullScreenHome'] = true;
?>
<div class="site-index">

    <!-- HERO -->
    <section class="zora-hero">
        <div class="zora-hero-bg" style="background-image: url('<?= Yii::getAlias('@web/images/zora_hero_bg_2.jpg') ?>');"></div>
        <div class="zora-hero-veil"></div>

        <div class="zora-hero-inner">
            <div class="zora-hero-main">
                <h1 class="zora-hero-title">Zora</h1>
                <h1 class="zora-hero-title zora-hero-title--gold zora-hero-title--italic">Musik</h1>
                <div class="zora-hero-divider" aria-hidden="true"></div>
            </div>
        </div>
    </section>

    <div class="site-index-content">
        <!-- MARQUEE -->
        <div class="zora-marquee" aria-hidden="true">
            <div class="zora-marquee-track">
                <?php for ($i = 0; $i < 2; $i++): ?>
                    <span>Sesi Akustik</span>
                    <span class="zora-marquee-dot"></span>
                    <span>Band Panggung</span>
                    <span class="zora-marquee-dot"></span>
                    <span>Tata Suara</span>
                    <span class="zora-marquee-dot"></span>
                    <span>Orgen Tunggal</span>
                    <span class="zora-marquee-dot"></span>
                    <span>Musik Pernikahan</span>
                    <span class="zora-marquee-dot"></span>
                    <span>Acara Perusahaan</span>
                    <span class="zora-marquee-dot"></span>
                <?php endfor ?>
            </div>
        </div>

        <!-- TENTANG SINGKAT -->
        <section class="zora-section" id="tentang-singkat">
            <div class="zora-section-head">
                <span class="zora-eyebrow">Kenalan Yuk</span>
                <h2 class="zora-section-title">Zora Musik — partner seru buat acaramu.</h2>
                <p class="zora-section-lead">
                    Dari resepsi pernikahan, ulang tahun, sampai gathering kantor, kami hadir bikin suasana acaramu makin hidup lewat sesi akustik, band panggung, orgen tunggal, dan tata suara yang rapi.
                </p>
            </div>

            <div class="zora-feature-grid">
                <article class="zora-feature-card">
                    <span class="zora-feature-icon"><?= Icon::svg('mic', 'zora-icon-lg') ?></span>
                    <h3>Penampil yang pas</h3>
                    <p>Personel dan formasi dipilih sesuai jenis acara, tamu, dan suasana yang kamu mau.</p>
                </article>
                <article class="zora-feature-card">
                    <span class="zora-feature-icon"><?= Icon::svg('speaker', 'zora-icon-lg') ?></span>
                    <h3>Sound yang bersih</h3>
                    <p>Perangkat dan penataan audio disiapkan tim kami, jadi suara tetap nyaman di telinga tamu.</p>
                </article>
                <article class="zora-feature-card">
                    <span class="zora-feature-icon"><?= Icon::svg('users', 'zora-icon-lg') ?></span>
                    <h3>Tim yang menemani</h3>
                    <p>Satu tim menangani jadwal, gladi, dan hari-H. Kamu cukup bilang butuh apa.</p>
                </article>
            </div>
        </section>

        <!-- ALUR -->
        <section class="zora-section">
            <div class="zora-section-head">
                <span class="zora-eyebrow">Alur Kerja Kami</span>
                <h2 class="zora-section-title">Tiga langkah, acara siap.</h2>
            </div>

            <div class="zora-steps">
                <article class="zora-step">
                    <span class="zora-step-number">01</span>
                    <h3>Pilih Paket</h3>
                    <p>Bandingkan formasi dan fasilitas, lalu pilih yang paling cocok dengan acaramu.</p>
                </article>
                <article class="zora-step">
                    <span class="zora-step-number">02</span>
                    <h3>Atur Jadwal</h3>
                    <p>Tentukan tanggal, jam, dan lokasi. Kalender kami menunjukkan slot yang masih tersedia.</p>
                </article>
                <article class="zora-step">
                    <span class="zora-step-number">03</span>
                    <h3>Tinggal Menikmati</h3>
                    <p>Setelah konfirmasi, tim kami menyiapkan semuanya sampai acara selesai.</p>
                </article>
            </div>
        </section>

        <!-- CUPLIKAN PENAMPILAN (SHOWREEL) -->
        <section class="zora-section" id="showreel">
            <div class="zora-section-head">
                <span class="zora-eyebrow">Intip Panggung Kami</span>
                <h2 class="zora-section-title">Cuplikan Aksi Panggung Zora Musik</h2>
                <p class="zora-section-lead">
                    Biar makin yakin, intip dulu keseruan tim Zora Musik saat menghibur tamu di berbagai acara.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <article class="rounded-2xl border border-neutral-800 bg-[#100e0a] overflow-hidden">
                    <div class="relative aspect-video bg-neutral-950">
                        <img src="<?= Yii::getAlias('@web/uploads/paket-zora-band-2.jpg') ?>"
                             alt="Showreel Zora Band Wedding"
                             class="w-full h-full object-cover opacity-85"
                             loading="lazy">
                        <a href="https://www.instagram.com/reel/DdwUMNNJvHK/?utm_source=ig_web_copy_link&bqrl=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA=="
                           target="_blank"
                           rel="noopener noreferrer"
                           class="absolute inset-0 flex flex-col items-center justify-center bg-black/45 hover:bg-black/30 transition text-center px-4">
                            <span class="w-14 h-14 rounded-full bg-amber-500 text-black flex items-center justify-center shadow-lg mb-3">
                                <svg class="w-6 h-6 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                            <span class="text-sm font-bold text-white">Tonton Cuplikan Full Band</span>
                            <span class="text-xs text-amber-300 mt-1">Buka Reels @zora_musik di Instagram</span>
                        </a>
                    </div>
                    <div class="p-4 flex items-center justify-between gap-2 text-xs text-neutral-300">
                        <strong class="text-white font-semibold">Penampilan Resepsi &amp; Pernikahan</strong>
                        <span class="text-amber-300">Format Band Zora</span>
                    </div>
                </article>

                <article class="rounded-2xl border border-neutral-800 bg-[#100e0a] overflow-hidden">
                    <div class="relative aspect-video bg-neutral-950">
                        <img src="<?= Yii::getAlias('@web/uploads/paket-zora-band-3.jpg') ?>"
                             alt="Showreel Zora Acoustic &amp; Stage"
                             class="w-full h-full object-cover opacity-85"
                             loading="lazy">
                        <a href="https://www.instagram.com/reel/DgC7bMoAfvv/?utm_source=ig_web_copy_link&fqnt=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA=="
                           target="_blank"
                           rel="noopener noreferrer"
                           class="absolute inset-0 flex flex-col items-center justify-center bg-black/45 hover:bg-black/30 transition text-center px-4">
                            <span class="w-14 h-14 rounded-full bg-amber-500 text-black flex items-center justify-center shadow-lg mb-3">
                                <svg class="w-6 h-6 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                            <span class="text-sm font-bold text-white">Tonton Cuplikan Akustik &amp; Panggung</span>
                            <span class="text-xs text-amber-300 mt-1">Buka Reels @zora_musik di Instagram</span>
                        </a>
                    </div>
                    <div class="p-4 flex items-center justify-between gap-2 text-xs text-neutral-300">
                        <strong class="text-white font-semibold">Acara Kantor, Gathering &amp; Akrab</strong>
                        <span class="text-amber-300">Akustik &amp; Orgen</span>
                    </div>
                </article>
            </div>
        </section>

        <!-- TESTIMONI & RATING PELANGGAN -->
        <?php if (!empty($reviews)): ?>
        <section class="zora-section" id="testimoni">
            <div class="zora-section-head">
                <span class="zora-eyebrow">Kata Pelanggan</span>
                <h2 class="zora-section-title">
                    Dipercaya di berbagai acara — <?= number_format($avgRating, 1) ?> / 5.0
                </h2>
                <p class="zora-section-lead">
                    Penilaian langsung dari <?= (int)$totalReviews ?> pelanggan setelah acara selesai dilaksanakan bersama tim Zora Musik.
                </p>
            </div>

            <div class="zora-feature-grid">
                <?php foreach ($reviews as $review): ?>
                    <article class="zora-feature-card">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="text-amber-400 text-sm tracking-wide" aria-label="Rating <?= (int)$review->rating ?> dari 5">
                                <?= str_repeat('★', (int)$review->rating) . str_repeat('☆', 5 - (int)$review->rating) ?>
                            </div>
                            <span class="text-[11px] font-semibold text-amber-300/90">
                                <?= Html::encode($review->paket?->nama_paket ?? 'Paket Zora') ?>
                            </span>
                        </div>
                        <p class="text-sm text-neutral-300 leading-relaxed mb-4">
                            <?= !empty($review->ulasan)
                                ? '"' . nl2br(Html::encode($review->ulasan)) . '"'
                                : 'Pelanggan memberikan penilaian ' . (int)$review->rating . ' bintang untuk penampilan Zora Musik.' ?>
                        </p>
                        <div class="pt-3 border-t border-neutral-800/80 flex items-center justify-between text-xs text-neutral-400">
                            <strong class="text-white font-semibold"><?= Html::encode($review->user?->nama ?? 'Pelanggan') ?></strong>
                            <span><?= date('d M Y', strtotime($review->tanggal_acara)) ?></span>
                        </div>
                    </article>
                <?php endforeach ?>
            </div>
        </section>
        <?php endif ?>

        <!-- CTA SECTION -->
        <section class="zora-cta">
            <div class="zora-cta-copy">
                <span class="zora-eyebrow">Yuk Rencanakan Momenmu</span>
                <h2>Lagi nyiapin acara spesial?</h2>
                <p>Ngobrol santai dulu aja, kami bantu pilihkan musik yang paling pas. Gratis konsultasi awal!</p>
            </div>
            <div class="zora-cta-actions">
                <a href="<?= Url::to(['/paket/index']) ?>" class="zora-btn zora-btn--gold">
                    Lihat Katalog Paket
                </a>
                <a href="<?= Url::to(['/site/about']) ?>" class="zora-btn zora-btn--ghost">
                    Tentang Kami
                </a>
            </div>
        </section>
    </div>
</div>
