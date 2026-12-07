<?php

/** @var yii\web\View $this */
/** @var app\models\User $user */
/** @var bool $isAdmin */
/** @var int $pendingOrders */

use yii\helpers\Html;

$this->title = 'Profil Saya — Zora Musik';
?>

<div class="dashboard-shell">
    <?= $this->render('_dashboard_sidebar', compact('user', 'isAdmin', 'pendingOrders')) ?>

    <main class="dashboard-content">
        <header class="dashboard-heading">
            <div>
                <h1>Profil Saya</h1>
                <p class="text-sm text-neutral-400 mt-1">Kelola informasi akun dan keamanan kata sandi Anda.</p>
            </div>
        </header>

        <section class="max-w-2xl rounded-2xl border border-neutral-800 bg-[#0e0c08] p-6 md:p-7 shadow-xl">
            <?= Html::beginForm(['/site/profile'], 'post', ['class' => 'space-y-5']) ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1.5" for="profile-nama">
                            Nama Lengkap
                        </label>
                        <input type="text" id="profile-nama" name="nama" required maxlength="100"
                               value="<?= Html::encode($user->nama) ?>"
                               class="w-full px-3.5 py-2.5 bg-neutral-900 border border-neutral-700 rounded-xl text-white text-sm focus:outline-none focus:border-amber-400 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1.5" for="profile-email">
                            Alamat Email
                        </label>
                        <input type="email" id="profile-email" disabled
                               value="<?= Html::encode($user->email) ?>"
                               class="w-full px-3.5 py-2.5 bg-neutral-950 border border-neutral-800 rounded-xl text-neutral-500 text-sm cursor-not-allowed">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1.5" for="profile-telp">
                        Nomor WhatsApp
                    </label>
                    <input type="text" id="profile-telp" name="no_telepon" required maxlength="20"
                           value="<?= Html::encode($user->no_telepon) ?>"
                           class="w-full px-3.5 py-2.5 bg-neutral-900 border border-neutral-700 rounded-xl text-white text-sm focus:outline-none focus:border-amber-400 transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1.5" for="profile-alamat">
                        Alamat Lengkap
                    </label>
                    <textarea id="profile-alamat" name="alamat" rows="3"
                              class="w-full px-3.5 py-2.5 bg-neutral-900 border border-neutral-700 rounded-xl text-white text-sm focus:outline-none focus:border-amber-400 transition resize-none"><?= Html::encode((string)$user->alamat) ?></textarea>
                </div>

                <div class="pt-4 border-t border-neutral-800">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider mb-1">Ubah Kata Sandi (Opsional)</h2>
                    <p class="text-xs text-neutral-400 mb-4">Kosongkan kolom di bawah ini jika tidak ingin mengganti kata sandi.</p>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1.5" for="profile-curr-pw">
                                Kata Sandi Saat Ini
                            </label>
                            <input type="password" id="profile-curr-pw" name="current_password" autocomplete="current-password"
                                   placeholder="Masukkan kata sandi saat ini"
                                   class="w-full px-3.5 py-2.5 bg-neutral-900 border border-neutral-700 rounded-xl text-white text-sm focus:outline-none focus:border-amber-400 transition">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1.5" for="profile-new-pw">
                                    Kata Sandi Baru
                                </label>
                                <input type="password" id="profile-new-pw" name="new_password" autocomplete="new-password"
                                       placeholder="Minimal 6 karakter"
                                       class="w-full px-3.5 py-2.5 bg-neutral-900 border border-neutral-700 rounded-xl text-white text-sm focus:outline-none focus:border-amber-400 transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-300 mb-1.5" for="profile-conf-pw">
                                    Konfirmasi Kata Sandi Baru
                                </label>
                                <input type="password" id="profile-conf-pw" name="confirm_password" autocomplete="new-password"
                                       placeholder="Ulangi kata sandi baru"
                                       class="w-full px-3.5 py-2.5 bg-neutral-900 border border-neutral-700 rounded-xl text-white text-sm focus:outline-none focus:border-amber-400 transition">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-black text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            <?= Html::endForm() ?>
        </section>
    </main>
</div>
