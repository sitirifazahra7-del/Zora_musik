<?php

/** @var yii\web\View $this */

use app\widgets\Icon;
use yii\helpers\Url;

$this->title = 'Tentang Kami — Zora Musik';
?>
<div class="site-about">

    <header class="zora-page-head">
        <h1>Tentang Zora Musik</h1>
        <p>
            Rumah bagi pemusik, penata suara, dan orang-orang yang percaya bahwa
            musik yang tepat bisa mengubah suasana sebuah acara.
        </p>
    </header>

    <!-- CERITA LENGKAP -->
    <section class="zora-about-story">
        <div class="zora-about-media">
            <img src="<?= Yii::getAlias('@web/images/zora-about-band.png') ?>" alt="Penampilan Zora Musik di sebuah acara">
            <span class="zora-about-media-caption">Panggung langsung &middot; Padang</span>
        </div>

        <div class="zora-about-copy">
            <span class="zora-eyebrow">Cerita kami</span>
            <h2>Musik yang dipilih dengan rasa, bukan sekadar daftar lagu.</h2>
            <p>
                Zora Musik adalah penyedia jasa hiburan musik yang melayani berbagai kebutuhan acara 
                di wilayah Padang dan sekitarnya. Kami berdiri dengan satu tujuan sederhana: membantu 
                setiap acara memiliki musik yang menyatu dengan konsep dan suasana yang diinginkan.
            </p>
            <p>
                Kami melayani berbagai jenis acara mulai dari resepsi pernikahan, ulang tahun, 
                gathering kantor, acara kampus, hingga event-event besar lainnya. Setiap acara 
                kami perlakukan sebagai cerita yang berbeda — dengan kebutuhan musik yang unik.
            </p>
            <p>
                Zora Musik menyediakan beberapa layanan utama termasuk sesi akustik, 
                band panggung, sewa tata suara, dan orgen tunggal. Tim kami terdiri dari 
                musisi-musisi berpengalaman yang siap memberikan penampilan terbaik.
            </p>
            <p>
                Mulai dari pemilihan formasi, aransemen lagu, penataan sound, sampai gladi sebelum hari-H.
                Semuanya diurus satu tim yang sama, supaya kamu tidak perlu berpindah-pindah koordinasi.
            </p>

            <div class="zora-about-points">
                <span><?= Icon::svg('check', 'zora-check-icon') ?> Tim dan perangkat sendiri</span>
                <span><?= Icon::svg('check', 'zora-check-icon') ?> Aransemen disesuaikan acara</span>
                <span><?= Icon::svg('check', 'zora-check-icon') ?> Satu koordinasi sampai selesai</span>
                <span><?= Icon::svg('check', 'zora-check-icon') ?> Melayani area Padang dan sekitarnya</span>
            </div>
        </div>
    </section>

    <!-- GALERI -->
    <section class="zora-section">
        <div class="zora-section-head">
            <span class="zora-eyebrow">Galeri</span>
            <h2 class="zora-section-title">Momen-momen yang kami hadirkan.</h2>
            <p class="zora-section-lead">
                Beberapa dokumentasi dari acara yang pernah kami tangani. Setiap panggung punya ceritanya sendiri.
            </p>
        </div>

        <div class="zora-gallery">
            <div class="zora-gallery-item zora-gallery-item--wide">
                <img src="<?= Yii::getAlias('@web/images/zora-moment-band.jpg') ?>" alt="Penampilan live band Zora Musik di sebuah acara">
                <div class="zora-gallery-overlay">
                    <span class="zora-gallery-caption">Live Performance</span>
                </div>
            </div>
            <div class="zora-gallery-item">
                <img src="<?= Yii::getAlias('@web/images/zora-moment-vocal.png') ?>" alt="Vokalis Zora Musik tampil di atas panggung">
                <div class="zora-gallery-overlay"><span class="zora-gallery-caption">Live Vocal</span></div>
            </div>
            <div class="zora-gallery-item">
                <img src="<?= Yii::getAlias('@web/images/zora-moment-drummer.png') ?>" alt="Pemain drum Zora Musik saat tampil">
                <div class="zora-gallery-overlay"><span class="zora-gallery-caption">Drum Performance</span></div>
            </div>
            <div class="zora-gallery-item">
                <img src="<?= Yii::getAlias('@web/images/zora-moment-saxophone.png') ?>" alt="Pemain saxophone Zora Musik saat tampil">
                <div class="zora-gallery-overlay"><span class="zora-gallery-caption">Saxophone Performance</span></div>
            </div>
            <div class="zora-gallery-item">
                <img src="<?= Yii::getAlias('@web/images/zora-moment-drummer-bw.png') ?>" alt="Pemain drum Zora Musik dalam foto hitam putih">
                <div class="zora-gallery-overlay"><span class="zora-gallery-caption">Behind the Music</span></div>
            </div>
        </div>
    </section>

    <section class="zora-section zora-location">
        <div class="zora-section-head">
            <span class="zora-eyebrow">Lokasi kami</span>
            <h2 class="zora-section-title">Kunjungi Zora Musik.</h2>
            <p class="zora-section-lead">
                ZORA GROUP, Jl. Sungai Lareh No. 8, Lubuk Minturun, Kota Padang, Sumatera Barat.
            </p>
        </div>
        <div class="zora-location-map">
            <iframe
                src="https://www.google.com/maps?q=ZORA+GROUP%2C+depan+sd+44%2C+Jl.+Sungai+lareh+No.8%2C+Lubuk+Minturun%2C+Kec.+Koto+Tangah%2C+Kota+Padang%2C+Sumatera+Barat+25586&amp;output=embed"
                title="Peta lokasi Zora Musik di Padang"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen>
            </iframe>
        </div>
    </section>

</div>
