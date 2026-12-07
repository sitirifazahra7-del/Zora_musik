<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\captcha\Captcha;
use yii\helpers\Url;

$this->title = 'Masuk Akun - Zora Musik';
?>

<div class="site-login my-auto py-4 flex items-center justify-center w-full">

    <!-- Card Login Profesional Hitam & Emas -->
    <div class="w-full max-w-3xl mx-auto rounded-2xl overflow-hidden shadow-2xl border border-neutral-800 bg-[#0d0d12]">
        <div class="grid grid-cols-1 md:grid-cols-12">

            <!-- Panel Kiri: Brand Showcase -->
            <div class="md:col-span-5 relative p-6 md:p-7 flex flex-col justify-between overflow-hidden bg-cover bg-center" style="background-image: linear-gradient(180deg, rgba(9,9,11,0.85) 0%, rgba(9,9,11,0.95) 100%), url('<?= Yii::getAlias('@web/images/zora_music_bg.jpg') ?>');">
                
                <div>
                    <?= $this->render('//layouts/_logo', ['height' => 46]) ?>
                    <span class="zora-login-badge">Portal pelanggan &amp; produksi</span>
                </div>

                <div class="my-6">
                    <h2 class="text-xl md:text-2xl font-extrabold text-white tracking-tight leading-snug mb-2">
                        Bikin Acaramu Makin <span class="text-amber-400">Berasa</span>
                    </h2>
                    <p class="text-neutral-400 text-xs leading-relaxed mb-4">
                        Masuk untuk pesan live band favoritmu, cek jadwal kosong, dan pantau status acaramu kapan saja.
                    </p>

                </div>

                <div class="text-[10px] text-neutral-500 font-medium">
                    &copy; <?= date('Y') ?> Zora Musik.
                </div>
            </div>

            <!-- Panel Kanan: Form Login -->
            <div class="md:col-span-7 p-6 md:p-8 bg-[#121217] flex flex-col justify-center border-t md:border-t-0 md:border-l border-neutral-800">
                <div class="mb-5">
                    <h3 class="text-xl font-bold text-white tracking-tight">Yuk, Masuk Dulu</h3>
                    <p class="text-neutral-400 text-xs mt-0.5">Masukkan email dan kata sandimu di sini</p>
                </div>

                <?php $form = ActiveForm::begin([
                    'id' => 'login-form',
                    'enableClientValidation' => true,
                ]); ?>

                <!-- Input Email -->
                <div class="mb-3.5">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1">
                        Alamat Email
                    </label>
                    <?php $emailIcon = '<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-neutral-500">'
                        . '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">'
                        . '<path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />'
                        . '</svg></div>'; ?>
                    <?= $form->field($model, 'email', [
                        'template' => '<div class="relative">' . $emailIcon . '{input}</div>{error}',
                        'options' => ['class' => 'mb-0'],
                    ])->input('email', [
                        'class' => 'w-full pl-9 pr-3.5 py-2 bg-neutral-900 border border-neutral-700 rounded-lg text-white text-xs md:text-sm focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition-colors',
                        'placeholder' => 'nama@email.com',
                        'autofocus' => true,
                    ]) ?>
                </div>

                <!-- Input Password -->
                <div class="mb-3.5">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1">
                        Kata Sandi
                    </label>
                    <?php
                    $lockIcon = '<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-neutral-500">'
                        . '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">'
                        . '<path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />'
                        . '</svg></div>';
                    $eyeToggle = '<button type="button" class="absolute inset-y-0 right-0 px-3 flex items-center text-neutral-400 hover:text-amber-400" data-password-toggle aria-label="Tampilkan kata sandi">'
                        . '<svg data-eye-open class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">'
                        . '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z" />'
                        . '<circle cx="12" cy="12" r="3" />'
                        . '</svg>'
                        . '<svg data-eye-closed class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">'
                        . '<path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.59a2 2 0 002.83 2.83M9.88 5.09A10.7 10.7 0 0112 4.88c6.25 0 9.75 7.12 9.75 7.12a16.4 16.4 0 01-3.16 3.93M6.23 6.24C3.68 8.03 2.25 12 2.25 12s3.5 7.12 9.75 7.12c1.22 0 2.31-.28 3.27-.73" />'
                        . '</svg></button>';
                    ?>
                    <?= $form->field($model, 'password', [
                        'template' => '<div class="relative">' . $lockIcon . '{input}' . $eyeToggle . '</div>{error}',
                        'options' => ['class' => 'mb-0'],
                    ])->passwordInput([
                        'class' => 'w-full pl-9 pr-10 py-2 bg-neutral-900 border border-neutral-700 rounded-lg text-white text-xs md:text-sm focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition-colors',
                        'placeholder' => 'Masukkan kata sandi',
                    ]) ?>
                </div>

                <div class="mb-4">
                    <?= $form->field($model, 'verifyCode', [
                        'template' => '{input}{error}',
                        'options' => ['class' => 'mb-0'],
                    ])->widget(Captcha::class, [
                        'template' => '<div class="flex flex-col gap-2 sm:flex-row sm:items-center">{image}{input}</div>',
                        'imageOptions' => ['alt' => 'Kode CAPTCHA', 'class' => 'rounded border border-neutral-700'],
                        'options' => [
                            'class' => 'w-full px-3 py-2 bg-neutral-900 border border-neutral-700 rounded-lg text-white text-xs md:text-sm focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition-colors',
                            'placeholder' => 'Masukkan kode CAPTCHA',
                            'autocomplete' => 'off',
                        ],
                    ]) ?>
                </div>

                <!-- Remember Me & Lupa Kata Sandi -->
                <div class="mb-4 flex items-center justify-between gap-2">
                    <?= $form->field($model, 'rememberMe', ['options' => ['class' => 'mb-0']])->checkbox([
                        'label' => '<span class="text-xs text-neutral-400 font-medium">Ingat kredensial saya</span>',
                        'encode' => false,
                        'class' => 'rounded border-neutral-700 bg-neutral-900 text-amber-500 focus:ring-amber-400',
                    ]) ?>
                    <a href="<?= Url::to(['/site/forgot-password']) ?>" class="text-xs text-amber-400 hover:text-amber-300 hover:underline font-medium">
                        Lupa kata sandi?
                    </a>
                </div>

                <?php
                $this->registerJs(<<<'JS'
                document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
                    toggle.addEventListener('click', () => {
                        const input = toggle.parentElement.querySelector('input');
                        const showPassword = input.type === 'password';
                        input.type = showPassword ? 'text' : 'password';
                        toggle.setAttribute('aria-label', showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                        toggle.querySelector('[data-eye-open]').classList.toggle('hidden', !showPassword);
                        toggle.querySelector('[data-eye-closed]').classList.toggle('hidden', showPassword);
                    });
                });
                JS);
                ?>

                <!-- Submit Button -->
                <div>
                    <?= Html::submitButton(
                        'Masuk ke Akun',
                        [
                            'class' => 'w-full py-2.5 px-4 rounded-lg bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 hover:from-amber-300 hover:to-amber-500 text-neutral-950 font-bold text-xs md:text-sm tracking-wide shadow-md shadow-amber-500/10 transition-all border-0 cursor-pointer',
                            'name' => 'login-button',
                        ],
                    ) ?>
                </div>

                <?php ActiveForm::end(); ?>

                <!-- Link Registrasi -->
                <div class="mt-5 pt-3.5 border-t border-neutral-800 text-center text-xs text-neutral-400">
                    Belum memiliki akun pelanggan?
                    <a href="<?= Url::to(['/site/register']) ?>" class="text-amber-400 font-semibold hover:text-amber-300 ml-1 hover:underline">
                        Daftar Akun Baru
                    </a>
                </div>

            </div>

        </div>
    </div>

</div>
