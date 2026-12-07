<?php

/** @var yii\web\View $this */
/** @var app\models\User $user */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Atur Ulang Kata Sandi — Zora Musik';
?>

<div class="my-auto py-8 flex items-center justify-center w-full">
    <div class="w-full max-w-md mx-auto rounded-2xl border border-neutral-800 bg-[#121217] p-7 shadow-2xl">
        <div class="mb-5">
            <?= $this->render('//layouts/_logo', ['height' => 38]) ?>
            <h1 class="text-xl font-bold text-white mt-4">Atur Ulang Kata Sandi</h1>
            <p class="text-xs text-neutral-400 mt-1">
                Masukkan kata sandi baru untuk akun <strong class="text-white"><?= Html::encode($user->email) ?></strong>.
            </p>
        </div>

        <?= Html::beginForm('', 'post', ['class' => 'space-y-4']) ?>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1.5" for="reset-new-pw">
                    Kata Sandi Baru
                </label>
                <input type="password" id="reset-new-pw" name="new_password" required minlength="6" autofocus
                       placeholder="Minimal 6 karakter"
                       class="w-full px-3.5 py-2.5 bg-neutral-900 border border-neutral-700 rounded-lg text-white text-sm focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition-colors">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1.5" for="reset-conf-pw">
                    Konfirmasi Kata Sandi Baru
                </label>
                <input type="password" id="reset-conf-pw" name="confirm_password" required minlength="6"
                       placeholder="Ulangi kata sandi baru"
                       class="w-full px-3.5 py-2.5 bg-neutral-900 border border-neutral-700 rounded-lg text-white text-sm focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition-colors">
            </div>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 hover:from-amber-300 hover:to-amber-500 text-neutral-950 font-bold text-xs md:text-sm tracking-wide shadow-md transition-all cursor-pointer">
                Simpan Kata Sandi Baru
            </button>
        <?= Html::endForm() ?>

        <div class="mt-5 pt-4 border-t border-neutral-800 text-center text-xs text-neutral-400">
            <a href="<?= Url::to(['/site/login']) ?>" class="text-amber-400 font-semibold hover:text-amber-300 hover:underline">
                Kembali ke Login
            </a>
        </div>
    </div>
</div>
