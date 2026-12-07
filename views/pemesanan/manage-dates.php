<?php

/** @var yii\web\View $this */
/** @var app\models\TanggalNonaktif $dateModel */
/** @var app\models\TanggalNonaktif[] $closedDates */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Kelola Tanggal — Zora Admin';
?>

<section class="mx-auto max-w-4xl space-y-8">
    <header>
        <a href="<?= Yii::$app->urlManager->createUrl(['/site/dashboard']) ?>" class="text-sm text-amber-300 hover:text-amber-200">Kembali ke dashboard</a>
        <h1 class="mt-4 text-3xl font-bold text-white">Kelola tanggal</h1>
        <p class="mt-2 text-sm text-neutral-400">Tanggal yang dinonaktifkan tidak dapat dipilih pelanggan saat memesan.</p>
    </header>

    <?php foreach (['success' => 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300', 'error' => 'border-red-500/30 bg-red-500/10 text-red-300'] as $type => $classes): ?>
        <?php if (Yii::$app->session->hasFlash($type)): ?>
            <div class="rounded-xl border px-4 py-3 text-sm <?= $classes ?>"><?= Html::encode(Yii::$app->session->getFlash($type)) ?></div>
        <?php endif ?>
    <?php endforeach ?>

    <div class="rounded-2xl border border-neutral-900 bg-[#0a0a0f] p-6">
        <h2 class="mb-5 text-lg font-semibold text-white">Nonaktifkan tanggal</h2>
        <?php $form = ActiveForm::begin(['id' => 'closed-date-form']); ?>
            <div class="grid gap-4 md:grid-cols-[1fr_2fr_auto] md:items-end">
                <?= $form->field($dateModel, 'tanggal')->input('date', [
                    'min' => date('Y-m-d'),
                    'class' => 'form-control',
                ])->label('Tanggal') ?>
                <?= $form->field($dateModel, 'alasan')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'Opsional, misalnya libur atau jadwal penuh',
                    'class' => 'form-control',
                ])->label('Catatan') ?>
                <?= Html::submitButton('Nonaktifkan', [
                    'class' => 'mb-3 rounded-xl bg-amber-500 px-5 py-3 text-sm font-bold text-black transition hover:bg-amber-400',
                ]) ?>
            </div>
        <?php ActiveForm::end(); ?>
    </div>

    <div class="overflow-hidden rounded-2xl border border-neutral-900 bg-[#0a0a0f]">
        <div class="border-b border-neutral-900 px-6 py-4">
            <h2 class="font-semibold text-white">Tanggal nonaktif</h2>
        </div>
        <?php if ($closedDates === []): ?>
            <p class="px-6 py-8 text-sm text-neutral-400">Belum ada tanggal yang dinonaktifkan.</p>
        <?php else: ?>
            <ul class="divide-y divide-neutral-900">
                <?php foreach ($closedDates as $closedDate): ?>
                    <li class="flex flex-wrap items-center justify-between gap-4 px-6 py-4">
                        <div>
                            <div class="font-semibold text-white"><?= Yii::$app->formatter->asDate($closedDate->tanggal, 'd MMMM yyyy') ?></div>
                            <?php if ($closedDate->alasan): ?>
                                <div class="mt-1 text-sm text-neutral-400"><?= Html::encode($closedDate->alasan) ?></div>
                            <?php endif ?>
                        </div>
                        <?= Html::beginForm(['/pemesanan/delete-closed-date', 'tanggal' => $closedDate->tanggal], 'post') ?>
                            <?= Html::submitButton('Aktifkan kembali', [
                                'class' => 'rounded-lg border border-neutral-700 px-4 py-2 text-xs font-semibold text-neutral-200 transition hover:border-amber-400 hover:text-amber-300',
                            ]) ?>
                        <?= Html::endForm() ?>
                    </li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </div>
</section>
