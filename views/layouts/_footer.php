<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use app\widgets\Icon;
use yii\helpers\Url;

$isAdmin = !Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin();
?>
<footer id="footer" class="zora-footer">
    <div class="container">
        <div class="zora-footer-grid">
            <div class="zora-footer-brand">
                <?= $this->render('_logo', ['height' => 48]) ?>
                <p class="zora-footer-tagline">
                    Hiburan musik langsung dan produksi akustik untuk momen yang ingin kamu ingat lama.
                </p>
                <a class="zora-footer-loc" href="https://maps.app.goo.gl/UyRyBxU1ZyTr7A497?g_st=iw" target="_blank" rel="noopener noreferrer">
                    <?= Icon::svg('map-pin', 'zora-footer-icon') ?> Lihat lokasi Zora Musik di Google Maps
                </a>
            </div>

            <nav class="zora-footer-col" aria-label="Tautan cepat">
                <h2>Jelajahi</h2>
                <a href="<?= Url::to(['/site/index']) ?>">Beranda</a>
                <a href="<?= Url::to(['/paket/index']) ?>">Katalog </a>
                <a href="<?= Url::to(['/site/about']) ?>">Pemesanan</a>
                <a href="<?= Url::to(['/site/about']) ?>">Tentang </a>
            </nav>

            <div class="zora-footer-col">
                <h2>Mulai rencana</h2>
                <?php if (!$isAdmin): ?>
                    <a href="<?= Url::to(['/pemesanan/create']) ?>">Pesan jadwal</a>
                <?php endif ?>
                <a href="<?= Url::to(['/site/login']) ?>">Masuk akun</a>
                <a href="<?= Url::to(['/site/register']) ?>">Daftar pelanggan</a>
            </div>

            <div class="zora-footer-col">
                <h2>Ngobrol dulu</h2>
                <a href="https://www.instagram.com/zora_musik/" target="_blank" rel="noopener noreferrer">
                    <svg class="zora-footer-icon zora-footer-brand-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                        <circle cx="12" cy="12" r="4"></circle>
                        <circle cx="17.5" cy="6.5" r="1" class="zora-footer-icon-fill"></circle>
                    </svg>
                    Instagram @zora_musik
                </a>
                <a href="https://wa.me/6285363359977" target="_blank" rel="noopener noreferrer">
                    <svg class="zora-footer-icon zora-footer-brand-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M20.5 11.7a8.5 8.5 0 0 1-12.6 7.4L3 20.5l1.4-4.7a8.5 8.5 0 1 1 16.1-4.1Z"></path>
                        <path d="M8.5 8.3c.4-.8.8-.8 1.2-.8h.4c.2 0 .4.1.5.4l.8 1.9c.1.3.1.5-.1.7l-.6.7c-.2.2-.2.4-.1.6.4.8 1.2 1.6 2 2 .2.1.4.1.6-.1l.8-.9c.2-.2.4-.3.7-.2l1.8.9c.3.1.4.3.4.5 0 .3-.2 1.1-.7 1.5-.5.5-1.2.7-2 .6-1.1-.2-2.5-.8-3.8-2-1.3-1.2-2.2-2.6-2.5-3.7-.3-.9 0-1.7.6-2.1Z"></path>
                    </svg>
                    +62 853-6335-9977
                </a>
                <a href="https://www.youtube.com/results?search_query=ZORA+RECORD+PADANG" target="_blank" rel="noopener noreferrer">
                    <svg class="zora-footer-icon zora-footer-brand-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="2.5" y="5" width="19" height="14" rx="4"></rect>
                        <path d="M10 9.5L15.5 12L10 14.5V9.5Z" class="zora-footer-icon-fill"></path>
                    </svg>
                     ZORA RECORD PADANG
                </a>
            </div>
        </div>

        <div class="zora-footer-bottom">
            <span>&copy; <?= date('Y') ?> Zora Musik.</span>
            <span>Hiburan Musik Langsung &amp; Produksi Akustik</span>
        </div>
    </div>
</footer>
