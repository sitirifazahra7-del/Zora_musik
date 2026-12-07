<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\RegisterForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\captcha\Captcha;
use yii\helpers\Url;

$this->title = 'Registrasi Akun Pelanggan - Zora Musik';

$inputClass = 'w-full px-3 py-2 bg-neutral-900 border border-neutral-700 rounded-lg text-white text-xs md:text-sm focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition-colors';
?>

<div class="site-register my-auto py-4 flex items-center justify-center w-full">

    <!-- Card Registrasi Profesional Hitam & Emas -->
    <div class="w-full max-w-4xl mx-auto rounded-2xl overflow-hidden shadow-2xl border border-neutral-800 bg-[#0d0d12]">
        <div class="grid grid-cols-1 md:grid-cols-12">

            <!-- Panel Kiri: Brand Showcase -->
            <div class="md:col-span-5 relative p-6 md:p-8 flex flex-col justify-between overflow-hidden bg-cover bg-center" style="background-image: linear-gradient(180deg, rgba(9,9,11,0.85) 0%, rgba(9,9,11,0.96) 100%), url('<?= Yii::getAlias('@web/images/zora_music_bg.jpg') ?>');">
                
                <div>
                    <?= $this->render('//layouts/_logo', ['height' => 46]) ?>
                    <span class="zora-login-badge">Registrasi pelanggan baru</span>
                </div>


            </div>

            <!-- Panel Kanan: Form Registrasi -->
            <div class="md:col-span-7 p-6 md:p-8 bg-[#121217] border-t md:border-t-0 md:border-l border-neutral-800">
                <div class="mb-4">
                    <h3 class="text-xl font-bold text-white tracking-tight">Pendaftaran Akun Baru</h3>
                    <p class="text-neutral-400 text-xs mt-0.5">Lengkapi data di bawah ini untuk membuat akun pelanggan</p>
                </div>

                <?php $form = ActiveForm::begin([
                    'id' => 'register-form',
                    'enableClientValidation' => true,
                ]); ?>

                <!-- Nama Lengkap -->
                <div class="mb-3">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1">
                        Nama Lengkap
                    </label>
                    <?= $form->field($model, 'nama', [
                        'template' => '{input}{error}',
                        'options' => ['class' => 'mb-0'],
                    ])->textInput([
                        'class' => $inputClass,
                        'placeholder' => 'Nama lengkap sesuai identitas',
                        'autofocus' => true,
                    ]) ?>
                </div>

                <!-- Email & No Telepon -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1">
                            Alamat Email
                        </label>
                        <?= $form->field($model, 'email', [
                            'template' => '{input}{error}',
                            'options' => ['class' => 'mb-0'],
                        ])->input('email', [
                            'class' => $inputClass,
                            'placeholder' => 'nama@email.com',
                        ]) ?>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1">
                            Nomor WhatsApp
                        </label>
                        <?= $form->field($model, 'no_telepon', [
                            'template' => '{input}{error}',
                            'options' => ['class' => 'mb-0'],
                        ])->textInput([
                            'class' => $inputClass,
                            'placeholder' => '08xxxxxxxxxx',
                        ]) ?>
                    </div>
                </div>

                <!-- Alamat -->
                <div class="mb-3">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1">
                        Alamat
                    </label>
                    <?= $form->field($model, 'alamat', [
                        'template' => '{input}{error}',
                        'options' => ['class' => 'mb-0'],
                    ])->textInput([
                        'class' => $inputClass,
                        'placeholder' => 'Masukkan alamat lengkap',
                    ]) ?>
                </div>

                <!-- Password & Konfirmasi Password -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <?= $form->field($model, 'password', [
                                'template' => '{input}{error}',
                                'options' => ['class' => 'mb-0'],
                            ])->passwordInput([
                                'class' => $inputClass . ' pr-10',
                                'placeholder' => 'Minimal 6 karakter',
                            ]) ?>
                            <button type="button" class="absolute inset-y-0 right-0 px-3 text-neutral-400 hover:text-amber-400" data-password-toggle aria-label="Tampilkan kata sandi">
                                <svg data-eye-open class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg data-eye-closed class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.59a2 2 0 002.83 2.83M9.88 5.09A10.7 10.7 0 0112 4.88c6.25 0 9.75 7.12 9.75 7.12a16.4 16.4 0 01-3.16 3.93M6.23 6.24C3.68 8.03 2.25 12 2.25 12s3.5 7.12 9.75 7.12c1.22 0 2.31-.28 3.27-.73" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1">
                            Konfirmasi Kata Sandi
                        </label>
                        <div class="relative">
                            <?= $form->field($model, 'password_repeat', [
                                'template' => '{input}{error}',
                                'options' => ['class' => 'mb-0'],
                            ])->passwordInput([
                                'class' => $inputClass . ' pr-10',
                                'placeholder' => 'Ulangi kata sandi',
                            ]) ?>
                            <button type="button" class="absolute inset-y-0 right-0 px-3 text-neutral-400 hover:text-amber-400" data-password-toggle aria-label="Tampilkan kata sandi">
                                <svg data-eye-open class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg data-eye-closed class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.59a2 2 0 002.83 2.83M9.88 5.09A10.7 10.7 0 0112 4.88c6.25 0 9.75 7.12 9.75 7.12a16.4 16.4 0 01-3.16 3.93M6.23 6.24C3.68 8.03 2.25 12 2.25 12s3.5 7.12 9.75 7.12c1.22 0 2.31-.28 3.27-.73" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <?= $form->field($model, 'verifyCode', [
                        'template' => '{input}{error}',
                        'options' => ['class' => 'mb-0'],
                    ])->widget(Captcha::class, [
                        'template' => '<div class="flex flex-col gap-2 sm:flex-row sm:items-center">{image}{input}</div>',
                        'imageOptions' => ['alt' => 'Kode CAPTCHA', 'class' => 'rounded border border-neutral-700'],
                        'options' => [
                            'class' => $inputClass,
                            'placeholder' => 'Masukkan kode CAPTCHA',
                            'autocomplete' => 'off',
                        ],
                    ]) ?>
                </div>

                <!-- Submit Button -->
                <div>
                    <?= Html::submitButton(
                        'Daftar Akun',
                        [
                            'class' => 'w-full py-2.5 px-4 rounded-lg bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 hover:from-amber-300 hover:to-amber-500 text-neutral-950 font-bold text-xs md:text-sm tracking-wide shadow-md shadow-amber-500/10 transition-all border-0 cursor-pointer',
                            'name' => 'register-button',
                        ],
                    ) ?>
                </div>

                <div class="mt-3.5 text-center text-xs text-neutral-500">
                    Sudah memiliki akun?
                    <a href="<?= Url::to(['/site/login']) ?>" class="text-amber-400 font-semibold hover:text-amber-300 ml-1 hover:underline">
                        Masuk ke Akun
                    </a>
                </div>

                <?php ActiveForm::end(); ?>

                <div class="text-center mt-3.5 text-[10px] text-neutral-500">
                    Dengan mendaftar, Anda menyetujui ketentuan pemesanan Zora Musik.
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
            </div>

        </div>
    </div>

</div>
