<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\ContactForm $model */

use app\widgets\Icon;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\captcha\Captcha;
use yii\helpers\Url;

$this->title = 'Kontak — Zora Musik';
$this->params['meta_description'] = 'Tanya paket, jadwal, atau kebutuhan acara kamu ke tim Zora Musik.';
?>
<?php if (Yii::$app->session->hasFlash('success')): ?>

<div class="site-contact site-contact-success">
    <div class="zora-contact-done">
        <span class="zora-contact-done-icon"><?= Icon::svg('check', 'zora-icon-lg') ?></span>
        <span class="zora-eyebrow">Pesan terkirim</span>
        <h1>Terima kasih sudah menyapa.</h1>
        <p>Pesanmu sudah masuk ke tim Zora Musik. Kami balas lewat email dalam satu sampai dua hari kerja.</p>

        <?php if (YII_DEBUG && Yii::$app->mailer->useFileTransport): ?>
            <p class="zora-contact-debug">
                Mode pengembangan: email disimpan di <code><?= Yii::getAlias(Yii::$app->mailer->fileTransportPath) ?></code>
            </p>
        <?php endif ?>

        <div class="zora-hero-actions">
            <a href="<?= Url::to(['/site/index']) ?>" class="zora-btn zora-btn--gold">Kembali ke beranda</a>
            <a href="<?= Url::to(['/site/contact']) ?>" class="zora-btn zora-btn--ghost">Kirim pesan lain</a>
        </div>
    </div>
</div>

<?php else: ?>

<div class="site-contact">
    <div class="zora-contact-card">
        <aside class="zora-contact-aside">
            <?= $this->render('//layouts/_logo', ['height' => 52]) ?>

            <div class="zora-contact-aside-copy">
                <span class="zora-eyebrow">Ngobrol dulu</span>
                <h1>Ceritakan acaramu, kami bantu susun musiknya.</h1>
                <p>
                    Mau tanya paket, cek jadwal, atau minta saran formasi?
                    Tulis saja di form sebelah. Tidak harus lengkap, kok.
                </p>
            </div>

            <ul class="zora-contact-list">
                <li><?= Icon::svg('mail', 'zora-contact-icon') ?><span>admin@zoramusik.com</span></li>
                <li><?= Icon::svg('map-pin', 'zora-contact-icon') ?><span>Padang, Sumatera Barat</span></li>
                <li><?= Icon::svg('clock', 'zora-contact-icon') ?><span>Senin &ndash; Sabtu, 09.00 &ndash; 20.00 WIB</span></li>
            </ul>
        </aside>

        <div class="zora-contact-form">
            <div class="zora-contact-form-head">
                <span class="zora-eyebrow">Formulir kontak</span>
                <h2>Tinggalkan pesan</h2>
                <p>Isi data di bawah, tim kami akan menghubungimu kembali.</p>
            </div>

            <?php $form = ActiveForm::begin([
                'id' => 'contact-form',
                'options' => ['class' => 'zora-form'],
            ]); ?>

            <div class="zora-form-grid">
                <?= $form->field($model, 'name', [
                    'template' => '{label}{input}{error}',
                    'options' => ['class' => 'zora-field'],
                    'labelOptions' => ['class' => 'zora-label'],
                ])->textInput([
                    'class' => 'form-control',
                    'placeholder' => 'Nama kamu',
                    'autofocus' => true,
                ])->label('Nama') ?>

                <?= $form->field($model, 'email', [
                    'template' => '{label}{input}{error}',
                    'options' => ['class' => 'zora-field'],
                    'labelOptions' => ['class' => 'zora-label'],
                ])->input('email', [
                    'class' => 'form-control',
                    'placeholder' => 'nama@email.com',
                ])->label('Email') ?>
            </div>

            <?= $form->field($model, 'subject', [
                'template' => '{label}{input}{error}',
                'options' => ['class' => 'zora-field'],
                'labelOptions' => ['class' => 'zora-label'],
            ])->textInput([
                'class' => 'form-control',
                'placeholder' => 'Contoh: Tanya paket acoustic untuk pernikahan',
            ])->label('Perihal') ?>

            <?= $form->field($model, 'body', [
                'template' => '{label}{input}{error}',
                'options' => ['class' => 'zora-field'],
                'labelOptions' => ['class' => 'zora-label'],
            ])->textarea([
                'class' => 'form-control',
                'rows' => 5,
                'placeholder' => 'Ceritakan tanggal, lokasi, dan suasana acara yang kamu bayangkan.',
            ])->label('Pesan') ?>

            <div class="zora-contact-verify">
                <?= $form->field($model, 'verifyCode', [
                    'enableLabel' => false,
                    'options' => ['class' => 'zora-field zora-field--captcha'],
                ])->widget(Captcha::class, [
                    'template' => '<div class="zora-captcha">{image}{input}</div>',
                    'imageOptions' => ['alt' => 'Kode verifikasi', 'class' => 'zora-captcha-img'],
                    'options' => ['class' => 'form-control', 'placeholder' => 'Kode di samping'],
                ]) ?>
            </div>

            <div class="zora-contact-submit">
                <p>Dengan mengirim pesan, kamu setuju kami menghubungi lewat email.</p>
                <?= Html::submitButton(
                    'Kirim pesan' . Icon::svg('arrow-right', 'zora-btn-icon'),
                    ['class' => 'zora-btn zora-btn--gold', 'name' => 'contact-button'],
                ) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<?php endif; ?>
