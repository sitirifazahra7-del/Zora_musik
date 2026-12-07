<?php

/** @var yii\web\View $this */
/** @var app\models\Pemesanan $model */
/** @var app\models\Paket[] $daftarPaket */
/** @var app\models\User $user */
/** @var int $initialStep */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;
use app\widgets\Icon;
use app\models\Pemesanan;

$this->title = 'RESERVASI — Zora Musik';

$inputClass = 'w-full px-4 py-3 bg-[#100e0a] border border-neutral-800 rounded-xl text-white text-sm focus:outline-none focus:border-amber-400 transition-colors';
$selectedPaket = null;
$pilihanPaket = [];
$packageData = [];
foreach ($daftarPaket as $p) {
    $pilihanPaket[$p->id_paket] = strtoupper($p->nama_paket);
    $packageData[(string)$p->id_paket] = [
        'name' => $p->nama_paket,
        'price' => (float)$p->harga,
        'formatted' => 'Rp ' . number_format((float)$p->harga, 0, ',', '.'),
    ];
    if ((string)$model->id_paket === (string)$p->id_paket) {
        $selectedPaket = $p;
    }
}

if ($model->jenis_pembayaran_awal === null || $model->jenis_pembayaran_awal === '') {
    $model->jenis_pembayaran_awal = 'DP';
}
if ($model->durasi_jam === null) {
    $model->durasi_jam = 3;
}
$model->metode_pembayaran = $model->metode_pembayaran ?: Pemesanan::METODE_PEMBAYARAN_TRANSFER_BANK;
$model->waktu_mulai = $model->waktu_mulai
    ? substr((string)$model->waktu_mulai, 0, 5)
    : '';

$paymentMethod = $model->jenis_pembayaran_awal ?: 'DP';
$initialDue = $selectedPaket
    ? (float)$selectedPaket->harga * ($paymentMethod === 'Lunas' ? 1 : 0.5)
    : 0;
$packageJson = json_encode(
    $packageData,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_THROW_ON_ERROR,
);
?>

<div class="pemesanan-create pb-24 px-2 md:px-0">
    <div class="mb-8">
        <a href="<?= Url::to(['/paket/index']) ?>"
           class="inline-flex items-center gap-2 text-sm text-neutral-400 hover:text-amber-300 transition-colors group">
            <svg class="w-3.5 h-3.5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Lihat paket musik
        </a>
    </div>

    <div class="booking-intro mb-8 p-6 md:p-8 rounded-3xl">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 mb-4 rounded-full border border-amber-300/20 bg-amber-300/10 text-amber-200 text-xs">
            <?= Icon::svg('music', 'zora-inline-icon') ?> Musik untuk momen spesialmu
        </div>
        <h1 class="text-4xl md:text-5xl font-serif text-white tracking-tight">Yuk, bikin acaramu makin berkesan!</h1>
        <p class="text-sm text-neutral-300 mt-3 max-w-xl leading-relaxed">
            Ceritakan sedikit tentang acaramu. Pilih paket dan jadwalnya, biar urusan musik kami yang bantu.
        </p>
    </div>

    <?php foreach (['success', 'warning', 'error', 'info'] as $type): ?>
        <?php if (Yii::$app->session->hasFlash($type)): ?>
            <?php
            $flashColors = [
                'success' => 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300',
                'warning' => 'border-amber-500/30 bg-amber-500/10 text-amber-300',
                'error' => 'border-red-500/30 bg-red-500/10 text-red-300',
                'info' => 'border-blue-500/30 bg-blue-500/10 text-blue-300',
            ];
            ?>
            <div class="mb-6 px-4 py-3 rounded-xl border text-sm <?= $flashColors[$type] ?>">
                <?= Html::encode(Yii::$app->session->getFlash($type)) ?>
            </div>
        <?php endif ?>
    <?php endforeach ?>

    <?php $form = ActiveForm::begin([
        'id' => 'form-pemesanan',
        'enableClientValidation' => false,
    ]); ?>

    <div class="booking-stepper mb-8 px-4 py-5 rounded-2xl">
        <div class="relative flex items-start justify-between" id="booking-stepper">
            <div class="absolute top-[18px] left-[12.5%] right-[12.5%] h-px bg-neutral-800 z-0 pointer-events-none">
                <div id="booking-progress" class="h-full bg-amber-400 transition-all duration-300" style="width:0%"></div>
            </div>
            <?php foreach (['Paket', 'Jadwal', 'Booking', 'Checkout'] as $i => $label): ?>
                <div class="relative z-10 flex flex-col items-center gap-2 flex-1" data-step-indicator="<?= $i ?>">
                    <div class="step-indicator-circle w-9 h-9 rounded-full border flex items-center justify-center text-xs font-bold bg-[#0d0c0a] border-neutral-800 text-neutral-500 transition-all">
                        <?= $i + 1 ?>
                    </div>
                    <div class="step-indicator-label text-center text-xs text-neutral-500 font-medium transition-colors">
                        <?= Html::encode($label) ?>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>

    <div class="space-y-6">
        <section class="booking-step" data-step="0">
            <div class="booking-step-grid grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="booking-card lg:col-span-7 p-6 md:p-8 rounded-2xl space-y-5">
                    <div>
                        <div class="text-xs font-semibold text-amber-300 mb-2">Langkah 1 · Paket musik</div>
                        <h2 class="text-2xl font-serif text-white">Pilih yang paling pas</h2>
                    </div>
                    <?= $form->field($model, 'id_paket', [
                        'template' => '{label}{input}{error}',
                        'options' => ['class' => 'mb-0'],
                        'labelOptions' => ['class' => 'block text-sm font-medium text-neutral-300 mb-2'],
                    ])->dropDownList($pilihanPaket, [
                        'class' => $inputClass,
                        'prompt' => 'Pilih paket musik',
                        'id' => 'booking-package',
                        'required' => true,
                    ]) ?>
                    <?php if ($selectedPaket): ?>
                        <p class="text-sm text-neutral-300 leading-relaxed"><?= Html::encode($selectedPaket->deskripsi) ?></p>
                    <?php else: ?>
                        <p class="text-sm text-neutral-400 leading-relaxed">Pilih paket untuk melihat detail dan harganya. Masih bingung? Santai, kamu bisa cek paketnya dulu.</p>
                    <?php endif ?>
                </div>

                <div class="booking-price-card lg:col-span-5 p-6 md:p-8 rounded-2xl flex flex-col justify-center">
                    <div class="text-sm text-neutral-300 mb-3">Harga paket pilihanmu</div>
                    <div id="package-estimate" class="text-3xl md:text-4xl font-bold text-amber-300 tracking-tight">
                        <?= $selectedPaket ? 'Rp ' . number_format((float)$selectedPaket->harga, 0, ',', '.') : 'Pilih paket' ?>
                    </div>
                    <p class="text-xs text-neutral-400 mt-2">Tenang, detail pesanan bisa kamu cek lagi sebelum dikirim.</p>
                </div>
            </div>
        </section>

        <section class="booking-step hidden" data-step="1" hidden>
            <div class="booking-step-grid booking-schedule-grid grid grid-cols-1 gap-6">
                <div class="booking-card p-6 md:p-8 rounded-2xl space-y-5">
                    <div>
                        <div class="text-xs font-semibold text-amber-300 mb-2">Langkah 2 · Waktu & tempat</div>
                        <h2 class="text-2xl font-serif text-white">Pilih tanggal</h2>
                    </div>
                    <div>
                        <?= $form->field($model, 'tanggal_acara', [
                            'template' => '{input}{error}',
                            'options' => ['class' => 'mb-0'],
                        ])->hiddenInput(['id' => 'booking-date']) ?>
                        <div class="booking-calendar rounded-2xl p-4 sm:p-5">
                            <div class="flex items-center justify-between gap-3 mb-4">
                                <button type="button" id="calendar-previous" aria-label="Bulan sebelumnya"
                                        class="w-9 h-9 rounded-lg border border-neutral-800 text-neutral-300 hover:border-amber-400 hover:text-amber-400 transition-colors">
                                    &lsaquo;
                                </button>
                                <div id="calendar-month-label" class="text-sm font-semibold text-white text-center" aria-live="polite"></div>
                                <button type="button" id="calendar-next" aria-label="Bulan berikutnya"
                                        class="w-9 h-9 rounded-lg border border-neutral-800 text-neutral-300 hover:border-amber-400 hover:text-amber-400 transition-colors">
                                    &rsaquo;
                                </button>
                            </div>
                            <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-medium text-neutral-400 mb-2">
                                <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                            </div>
                            <div id="calendar-days" class="grid grid-cols-7 gap-1" aria-label="Tanggal acara"></div>
                            <div id="calendar-status" class="min-h-5 mt-3 text-[10px] text-neutral-500" role="status"></div>
                            <div class="flex flex-wrap gap-x-4 gap-y-2 mt-3 pt-3 border-t border-neutral-800 text-[10px] text-neutral-400">
                                <span class="inline-flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-sm bg-neutral-800 border border-neutral-700"></i>Tersedia</span>
                                <span class="inline-flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-sm bg-yellow-500/25 border border-yellow-500/50"></i>Sisa 1 slot</span>
                                <span class="inline-flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-sm bg-red-500/25 border border-red-500/50"></i>Penuh</span>
                            </div>
                        </div>
                        <div id="calendar-selected-date" class="mt-3 text-sm text-amber-200">
                            Pilih tanggal acara pada kalender.
                        </div>
                        <div id="calendar-selection-error" class="hidden mt-2 text-xs text-red-400" role="alert"></div>
                        <p class="text-xs text-neutral-500 mt-2">Tanggal merah sudah penuh. Maksimal ada 2 acara setiap hari.</p>
                    </div>
                    <div>
                        <?= $form->field($model, 'waktu_mulai', [
                            'template' => '{input}{error}',
                            'options' => ['class' => 'mb-0'],
                        ])->hiddenInput(['id' => 'booking-time']) ?>
                        <div class="text-sm font-medium text-neutral-300 mb-2">Pilih waktu</div>
                        <div class="grid grid-cols-2 gap-3" role="group" aria-label="Pilih waktu acara">
                            <button type="button" class="booking-time-button rounded-xl border border-neutral-800 bg-neutral-900 px-4 py-3 text-sm font-semibold text-neutral-300 transition-colors hover:border-yellow-400 hover:text-yellow-300" data-time-value="12:00" aria-pressed="false">
                                Siang
                            </button>
                            <button type="button" class="booking-time-button rounded-xl border border-neutral-800 bg-neutral-900 px-4 py-3 text-sm font-semibold text-neutral-300 transition-colors hover:border-yellow-400 hover:text-yellow-300" data-time-value="19:00" aria-pressed="false">
                                Malam
                            </button>
                        </div>
                        <div id="booking-time-error" class="hidden mt-2 text-xs text-red-400" role="alert">Pilih waktu acara terlebih dahulu.</div>
                    </div>
                    <?= $form->field($model, 'lokasi_acara', [
                        'template' => '{label}{input}{error}',
                        'options' => ['class' => 'mb-0'],
                        'labelOptions' => ['class' => 'block text-sm font-medium text-neutral-300 mb-2'],
                    ])->textInput([
                        'class' => $inputClass,
                        'placeholder' => 'Contoh: Grand Ballroom, Padang',
                        'id' => 'booking-location',
                        'required' => true,
                    ]) ?>
                </div>

            </div>
        </section>

        <section class="booking-step hidden" data-step="2" hidden>
            <div class="booking-step-grid grid grid-cols-1 gap-6">
                <div class="booking-card p-6 md:p-8 rounded-2xl space-y-5">
                    <div class="text-xs font-semibold text-amber-300 mb-2">Langkah 3 · Booking</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="booking-profile-field p-4 rounded-xl">
                            <div class="text-xs text-neutral-400 mb-1">Nama lengkap</div>
                            <div class="text-sm text-white font-medium"><?= Html::encode($user->nama) ?></div>
                        </div>
                        <div class="booking-profile-field p-4 rounded-xl">
                            <div class="text-xs text-neutral-400 mb-1">WhatsApp</div>
                            <div class="text-sm text-white font-medium"><?= Html::encode($user->no_telepon) ?></div>
                        </div>
                        <div class="booking-profile-field p-4 rounded-xl sm:col-span-2">
                            <div class="text-xs text-neutral-400 mb-1">Email</div>
                            <div class="text-sm text-white font-medium"><?= Html::encode($user->email) ?></div>
                        </div>
                    </div>
                    <?php $eventNameInputOptions = [
                        'class' => $inputClass,
                        'maxlength' => 150,
                        'placeholder' => 'Contoh: Resepsi Dinda & Rafi',
                        'id' => 'booking-event-name',
                        'required' => true,
                    ]; ?>
                    <?= $form->field($model, 'nama_acara', [
                        'template' => '{label}{input}{error}',
                        'options' => ['class' => 'mb-0'],
                        'labelOptions' => ['class' => 'block text-sm font-medium text-neutral-300 mb-2'],
                    ])->textInput($eventNameInputOptions) ?>
                    <?= $form->field($model, 'catatan_acara', [
                        'template' => '{label}{input}{error}',
                        'options' => ['class' => 'mb-0'],
                        'labelOptions' => ['class' => 'block text-sm font-medium text-neutral-300 mb-2'],
                    ])->label('Catatan Acara (Opsional)')->textarea([
                        'class' => $inputClass,
                        'rows' => 4,
                        'placeholder' => 'Tambahkan catatan acara jika ada.',
                        'id' => 'booking-notes',
                    ]) ?>
                </div>
            </div>
        </section>

        <section class="booking-step hidden" data-step="3" hidden>
            <div class="booking-step-grid grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="booking-card lg:col-span-7 p-6 md:p-8 rounded-2xl">
                    <div class="text-xs font-semibold text-amber-300 mb-2">Langkah 4 · Tinggal sedikit lagi</div>
                    <h2 class="text-2xl font-serif text-white mb-2">Checkout</h2>
                    <p class="text-sm text-neutral-400 mb-6">Pastikan semua detailnya sudah pas sebelum pesanan dikirim.</p>
                    <dl class="space-y-4 text-xs">
                        <div class="flex justify-between gap-4 border-b border-neutral-900 pb-3">
                            <dt class="text-neutral-500">Layanan</dt><dd id="summary-package" class="text-right font-semibold text-white">—</dd>
                        </div>
                        <div class="flex justify-between gap-4 border-b border-neutral-900 pb-3">
                            <dt class="text-neutral-500">Nama Acara</dt><dd id="summary-event" class="text-right font-semibold text-white">—</dd>
                        </div>
                        <div class="flex justify-between gap-4 border-b border-neutral-900 pb-3">
                            <dt class="text-neutral-500">Tanggal</dt><dd id="summary-date" class="text-right font-semibold text-white">—</dd>
                        </div>
                        <div class="flex justify-between gap-4 border-b border-neutral-900 pb-3">
                            <dt class="text-neutral-500">Waktu</dt><dd id="summary-schedule" class="text-right font-semibold text-white">—</dd>
                        </div>
                        <div class="flex justify-between gap-4 border-b border-neutral-900 pb-3">
                            <dt class="text-neutral-500">Lokasi</dt><dd id="summary-location" class="text-right font-semibold text-white">—</dd>
                        </div>
                        <div class="flex justify-between gap-4 pt-1">
                            <dt class="text-neutral-400 font-semibold">Total Harga Paket</dt>
                            <dd id="summary-total" class="text-right font-bold text-white">—</dd>
                        </div>
                    </dl>
                </div>

                <div class="booking-card lg:col-span-5 p-6 md:p-8 rounded-2xl space-y-4">
                    <div class="text-sm font-semibold text-amber-300">Pilih Metode Pembayaran</div>
                    <?= $form->field($model, 'metode_pembayaran', [
                        'template' => '{input}{error}',
                        'options' => ['class' => 'mb-0'],
                    ])->hiddenInput(['id' => 'payment-method-input']) ?>
                    <div class="grid grid-cols-2 gap-3" role="group" aria-label="Pilih metode pembayaran">
                        <button type="button" class="booking-payment-option payment-method-option flex flex-col items-center gap-2 p-4 rounded-xl text-sm font-semibold text-neutral-300 transition-colors" data-payment-method="transfer_bank" aria-pressed="false">
                            <svg class="w-5 h-5 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M4 10V7l8-4 8 4v3M5 10v8M9 10v8M15 10v8M19 10v8M3 18h18M2 21h20"/>
                            </svg>
                            Transfer Bank
                        </button>
                        <button type="button" class="booking-payment-option payment-method-option flex flex-col items-center gap-2 p-4 rounded-xl text-sm font-semibold text-neutral-300 transition-colors" data-payment-method="e_wallet" aria-pressed="false">
                            <svg class="w-5 h-5 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" aria-hidden="true">
                                <rect x="6" y="2" width="12" height="20" rx="2.5"/>
                                <path stroke-linecap="round" d="M10 18h4"/>
                            </svg>
                            E-Wallet
                        </button>
                    </div>
                    <div class="text-xs font-semibold text-neutral-300 pt-2">Pilih skema pembayaran</div>
                    <label for="payment-dp" class="booking-payment-option flex gap-3 p-4 rounded-xl cursor-pointer transition-colors">
                        <?= Html::activeRadio($model, 'jenis_pembayaran_awal', [
                            'value' => 'DP',
                            'uncheck' => false,
                            'id' => 'payment-dp',
                            'class' => 'mt-1 accent-amber-400',
                            'required' => true,
                        ]) ?>
                        <span class="block">
                            <span class="block text-sm font-semibold text-white">DP dulu · 50%</span>
                            <span class="block text-xs text-neutral-400 mt-1">Sisanya bisa dibayar setelah DP terverifikasi.</span>
                        </span>
                    </label>
                    <label for="payment-full" class="booking-payment-option flex gap-3 p-4 rounded-xl cursor-pointer transition-colors">
                        <?= Html::activeRadio($model, 'jenis_pembayaran_awal', [
                            'value' => 'Lunas',
                            'uncheck' => false,
                            'id' => 'payment-full',
                            'class' => 'mt-1 accent-amber-400',
                            'required' => true,
                        ]) ?>
                        <span class="block">
                            <span class="block text-sm font-semibold text-white">Langsung lunas · 100%</span>
                            <span class="block text-xs text-neutral-400 mt-1">Beres sekalian, nggak ada tagihan lanjutan.</span>
                        </span>
                    </label>
                    <div class="booking-payment-total flex justify-between items-center gap-3 rounded-xl p-4">
                        <span id="payment-due-label" class="text-sm text-neutral-200">Dibayar sekarang</span>
                        <span id="payment-due" class="text-lg font-bold text-amber-200">
                            Rp <?= number_format($initialDue, 0, ',', '.') ?>
                        </span>
                    </div>
                    <p class="text-xs text-neutral-400 leading-relaxed">Bukti transfer bisa kamu unggah nanti dari halaman detail pesanan.</p>
                </div>
            </div>
        </section>
    </div>

    <div class="booking-actions flex flex-col-reverse sm:flex-row justify-end gap-3 mt-6">
        <button type="button" id="booking-back" class="hidden px-6 py-3 rounded-xl bg-neutral-900 border border-neutral-700 text-neutral-200 text-sm font-semibold hover:border-amber-400 hover:text-amber-300 transition-colors cursor-pointer">
            Kembali
        </button>
        <button type="button" id="booking-next" class="min-w-[160px] justify-center px-8 py-3 rounded-xl border-0 bg-amber-500 hover:bg-amber-400 text-black text-sm font-semibold shadow-lg shadow-amber-500/10 hover:shadow-amber-500/20 transition-all duration-200 inline-flex items-center cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-300 focus-visible:ring-offset-2 focus-visible:ring-offset-[#0a0a0f]">
            Selanjutnya
        </button>
        <?= Html::submitButton('Konfirmasi Pesanan', [
            'id' => 'booking-submit',
            'class' => 'hidden px-6 py-3.5 rounded-xl border-0 bg-amber-500 hover:bg-amber-400 text-black text-sm font-bold transition-colors cursor-pointer',
            'name' => 'submit-pemesanan',
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
$calendarUrlJson = json_encode(
    Url::to(['/pemesanan/calendar-availability']),
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_THROW_ON_ERROR,
);
$this->registerJs(<<<JS
(() => {
    const form = document.getElementById('form-pemesanan');
    const steps = Array.from(document.querySelectorAll('.booking-step'));
    const indicators = Array.from(document.querySelectorAll('[data-step-indicator]'));
    const progress = document.getElementById('booking-progress');
    const backButton = document.getElementById('booking-back');
    const nextButton = document.getElementById('booking-next');
    const submitButton = document.getElementById('booking-submit');
    const packageSelect = document.getElementById('booking-package');
    const dateInput = document.getElementById('booking-date');
    const calendarDays = document.getElementById('calendar-days');
    const calendarMonthLabel = document.getElementById('calendar-month-label');
    const calendarStatus = document.getElementById('calendar-status');
    const selectedDateLabel = document.getElementById('calendar-selected-date');
    const selectionError = document.getElementById('calendar-selection-error');
    const calendarUrl = {$calendarUrlJson};
    const timeInput = document.getElementById('booking-time');
    const timeButtons = Array.from(document.querySelectorAll('[data-time-value]'));
    const timeSelectionError = document.getElementById('booking-time-error');
    const locationInput = document.getElementById('booking-location');
    const eventInput = document.getElementById('booking-event-name');
    const paymentInputs = Array.from(document.querySelectorAll('input[name="Pemesanan[jenis_pembayaran_awal]"]'));
    const estimate = document.getElementById('package-estimate');
    const totalSummary = document.getElementById('summary-total');
    const dueAmount = document.getElementById('payment-due');
    const dueLabel = document.getElementById('payment-due-label');
    const paymentMethodInput = document.getElementById('payment-method-input');
    const paymentMethodButtons = Array.from(document.querySelectorAll('[data-payment-method]'));
    const packages = {$packageJson};
    const initialStep = {$initialStep};
    let currentStep = 0;
    let calendarCursor = dateInput.value
        ? new Date(dateInput.value + 'T00:00:00')
        : new Date();
    calendarCursor.setDate(1);
    let calendarBookings = null;
    let loadedCalendarMonth = '';
    let calendarRequest = 0;

    const formatCurrency = amount => 'Rp ' + new Intl.NumberFormat('id-ID').format(amount || 0);
    const setText = (id, value, fallback = '—') => {
        document.getElementById(id).textContent = value || fallback;
    };
    const localDateString = (year, month, day) =>
        year + '-' + String(month + 1).padStart(2, '0') + '-' + String(day).padStart(2, '0');

    const renderCalendar = () => {
        const year = calendarCursor.getFullYear();
        const month = calendarCursor.getMonth();
        const monthKey = year + '-' + String(month + 1).padStart(2, '0');
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        const firstWeekday = (new Date(year, month, 1).getDay() + 6) % 7;
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const isLoading = loadedCalendarMonth !== monthKey || calendarBookings === null;

        calendarMonthLabel.textContent = calendarCursor.toLocaleDateString('id-ID', {
            month: 'long',
            year: 'numeric'
        });
        calendarDays.replaceChildren();

        for (let blank = 0; blank < firstWeekday; blank++) {
            const spacer = document.createElement('span');
            spacer.setAttribute('aria-hidden', 'true');
            calendarDays.appendChild(spacer);
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const date = localDateString(year, month, day);
            const booked = calendarBookings ? (calendarBookings[date] || 0) : 0;
            const full = booked >= 2;
            const oneSlotLeft = booked === 1;
            const isPast = new Date(year, month, day) <= today;
            const isSelected = dateInput.value === date;
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = String(day);
            button.dataset.calendarDate = date;
            button.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
            button.setAttribute('aria-label', date + (full ? ', penuh' : oneSlotLeft ? ', sisa satu slot' : ', tersedia'));
            button.disabled = isLoading || full || isPast;
            button.className = 'h-10 sm:h-11 rounded-lg border text-xs font-medium transition-colors disabled:cursor-not-allowed ';

            if (full) {
                button.className += 'bg-red-500/20 border-red-500/50 text-red-300';
                button.title = 'Kuota tanggal ini sudah penuh';
            } else if (isPast) {
                button.className += 'bg-neutral-950 border-neutral-900 text-neutral-700';
                button.title = 'Tanggal sudah lewat';
            } else if (oneSlotLeft) {
                button.className += 'bg-yellow-500/15 border-yellow-500/40 text-yellow-300 hover:bg-yellow-500/25';
                button.title = 'Sisa satu slot';
            } else {
                button.className += 'bg-neutral-900 border-neutral-800 text-neutral-300 hover:border-amber-400 hover:text-amber-300';
                button.title = 'Tanggal tersedia';
            }
            if (isSelected) {
                button.className += ' ring-2 ring-amber-400 ring-offset-1 ring-offset-neutral-950';
            }
            calendarDays.appendChild(button);
        }

        calendarStatus.textContent = isLoading
            ? 'Memuat ketersediaan tanggal...'
            : 'Pilih tanggal yang tersedia untuk acara Anda.';
        selectedDateLabel.textContent = dateInput.value
            ? 'Tanggal dipilih: ' + new Date(dateInput.value + 'T00:00:00').toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            })
            : 'Pilih tanggal acara pada kalender.';
    };

    const loadCalendarAvailability = async () => {
        const year = calendarCursor.getFullYear();
        const month = calendarCursor.getMonth() + 1;
        const monthKey = year + '-' + String(month).padStart(2, '0');
        const requestId = ++calendarRequest;
        calendarBookings = null;
        loadedCalendarMonth = '';
        renderCalendar();

        const url = new URL(calendarUrl, window.location.origin);
        url.searchParams.set('year', String(year));
        url.searchParams.set('month', String(month));

        try {
            const response = await fetch(url.toString(), {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) {
                throw new Error('Ketersediaan tanggal tidak dapat dimuat.');
            }
            const bookings = await response.json();
            if (requestId !== calendarRequest) {
                return;
            }
            if (!bookings || typeof bookings !== 'object' || Array.isArray(bookings)) {
                throw new Error('Data ketersediaan tanggal tidak valid.');
            }
            calendarBookings = bookings;
            loadedCalendarMonth = monthKey;
            renderCalendar();
        } catch (error) {
            if (requestId !== calendarRequest) {
                return;
            }
            calendarStatus.textContent = 'Ketersediaan tanggal gagal dimuat. ';
            const retryButton = document.createElement('button');
            retryButton.type = 'button';
            retryButton.className = 'text-amber-400 underline';
            retryButton.textContent = 'Coba lagi';
            retryButton.addEventListener('click', loadCalendarAvailability);
            calendarStatus.appendChild(retryButton);
            console.error(error);
        }
    };

    document.getElementById('calendar-previous').addEventListener('click', () => {
        calendarCursor.setMonth(calendarCursor.getMonth() - 1);
        loadCalendarAvailability();
    });
    document.getElementById('calendar-next').addEventListener('click', () => {
        calendarCursor.setMonth(calendarCursor.getMonth() + 1);
        loadCalendarAvailability();
    });
    calendarDays.addEventListener('click', event => {
        const button = event.target.closest('[data-calendar-date]');
        if (!button || button.disabled) {
            return;
        }
        dateInput.value = button.dataset.calendarDate;
        selectionError.classList.add('hidden');
        selectionError.textContent = '';
        renderCalendar();
        refreshSummary();
    });

    const updateTimeSelection = () => {
        timeButtons.forEach(button => {
            const isSelected = button.dataset.timeValue === timeInput.value;
            button.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
            button.classList.toggle('border-yellow-400', isSelected);
            button.classList.toggle('bg-yellow-500/15', isSelected);
            button.classList.toggle('text-yellow-300', isSelected);
            button.classList.toggle('border-neutral-800', !isSelected);
            button.classList.toggle('bg-neutral-900', !isSelected);
            button.classList.toggle('text-neutral-300', !isSelected);
        });
    };
    timeButtons.forEach(button => button.addEventListener('click', () => {
        timeInput.value = button.dataset.timeValue;
        timeSelectionError.classList.add('hidden');
        updateTimeSelection();
        refreshSummary();
    }));

    const updatePaymentMethodSelection = () => {
        paymentMethodButtons.forEach(button => {
            const isSelected = button.dataset.paymentMethod === paymentMethodInput.value;
            button.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
            button.classList.toggle('border-amber-400', isSelected);
            button.classList.toggle('bg-amber-500/10', isSelected);
            button.classList.toggle('text-amber-300', isSelected);
            button.classList.toggle('border-neutral-800', !isSelected);
            button.classList.toggle('text-neutral-300', !isSelected);
        });
    };
    paymentMethodButtons.forEach(button => button.addEventListener('click', () => {
        paymentMethodInput.value = button.dataset.paymentMethod;
        updatePaymentMethodSelection();
        refreshSummary();
    }));

    const refreshSummary = () => {
        const selectedPackage = packages[packageSelect.value];
        const total = selectedPackage ? selectedPackage.price : 0;
        const fullPayment = document.getElementById('payment-full').checked;
        estimate.textContent = selectedPackage ? selectedPackage.formatted : 'Pilih paket';
        setText('summary-package', selectedPackage ? selectedPackage.name : '');
        setText('summary-event', eventInput.value.trim());
        setText('summary-date', dateInput.value ? new Date(dateInput.value + 'T00:00:00').toLocaleDateString('id-ID', {
            day: 'numeric', month: 'long', year: 'numeric'
        }) : '');
        setText('summary-schedule', timeInput.value ? timeInput.value + ' WIB' : '');
        setText('summary-location', locationInput.value.trim());
        totalSummary.textContent = selectedPackage ? formatCurrency(total) : '—';
        dueAmount.textContent = selectedPackage ? formatCurrency(total * (fullPayment ? 1 : 0.5)) : '—';
        dueLabel.textContent = fullPayment ? 'Pembayaran lunas' : 'Harus dibayar sekarang';
    };

    const showStep = index => {
        currentStep = index;
        steps.forEach((step, stepIndex) => {
            step.hidden = stepIndex !== index;
            step.classList.toggle('hidden', stepIndex !== index);
        });
        indicators.forEach((indicator, stepIndex) => {
            const circle = indicator.querySelector('.step-indicator-circle');
            const label = indicator.querySelector('.step-indicator-label') || indicator.querySelector('div:last-child');
            const isCurrent = stepIndex === index;
            const isDone = stepIndex < index;
            const doneOrActive = stepIndex <= index;
            circle.classList.toggle('ring-4', isCurrent);
            circle.classList.toggle('ring-amber-400/15', isCurrent);
            circle.classList.toggle('bg-amber-400/20', isCurrent);
            circle.classList.toggle('border-amber-400', doneOrActive);
            circle.classList.toggle('text-amber-300', doneOrActive);
            circle.classList.toggle('border-neutral-800', !doneOrActive);
            circle.classList.toggle('text-neutral-500', !doneOrActive);
            circle.classList.toggle('bg-[#0d0c0a]', !doneOrActive);
            circle.innerHTML = isDone
                ? '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7"/></svg>'
                : String(stepIndex + 1);
            label.classList.toggle('text-amber-400', isCurrent);
            label.classList.toggle('font-semibold', isCurrent);
            label.classList.toggle('text-neutral-300', isDone);
            label.classList.toggle('text-neutral-500', !doneOrActive);
        });
        progress.style.width = (index / (steps.length - 1) * 100) + '%';
        backButton.classList.toggle('hidden', index === 0);
        nextButton.classList.toggle('hidden', index === steps.length - 1);
        submitButton.classList.toggle('hidden', index !== steps.length - 1);
        refreshSummary();
    };

    const validateStep = index => {
        if (index === 1) {
            const selectedDate = dateInput.value;
            const selectedMonth = selectedDate ? selectedDate.slice(0, 7) : '';
            const count = calendarBookings && selectedMonth === loadedCalendarMonth
                ? (calendarBookings[selectedDate] || 0)
                : null;
            if (!selectedDate || count === null || count >= 2) {
                selectionError.textContent = !selectedDate
                    ? 'Pilih tanggal acara terlebih dahulu.'
                    : count === null
                        ? 'Tunggu hingga ketersediaan kalender selesai dimuat.'
                        : 'Tanggal tersebut sudah penuh. Silakan pilih tanggal lain.';
                selectionError.classList.remove('hidden');
                calendarDays.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            }
            selectionError.classList.add('hidden');

            if (!timeInput.value) {
                timeSelectionError.classList.remove('hidden');
                timeButtons[0].focus();
                return false;
            }
            timeSelectionError.classList.add('hidden');
        }

        const fields = Array.from(steps[index].querySelectorAll('input, select, textarea'))
            .filter(field => field.willValidate);
        const invalidField = fields.find(field => !field.checkValidity());
        if (invalidField) {
            invalidField.reportValidity();
            invalidField.focus();
            return false;
        }
        return true;
    };

    nextButton.addEventListener('click', () => {
        if (validateStep(currentStep)) {
            showStep(Math.min(currentStep + 1, steps.length - 1));
        }
    });
    backButton.addEventListener('click', () => showStep(Math.max(currentStep - 1, 0)));
    [packageSelect, dateInput, locationInput, eventInput, ...paymentInputs]
        .forEach(field => field.addEventListener('input', refreshSummary));
    paymentInputs.forEach(field => field.addEventListener('change', refreshSummary));
    form.addEventListener('submit', event => {
        const firstInvalidStep = steps.findIndex(step =>
            Array.from(step.querySelectorAll('input, select, textarea'))
                .some(field => field.willValidate && !field.checkValidity())
        );
        if (firstInvalidStep !== -1) {
            event.preventDefault();
            showStep(firstInvalidStep);
            validateStep(firstInvalidStep);
        }
    });

    const serverErrorStep = steps.findIndex(step => step.querySelector('.is-invalid'));
    showStep(serverErrorStep === -1 ? initialStep : serverErrorStep);
    updateTimeSelection();
    updatePaymentMethodSelection();
    loadCalendarAvailability();
})();
JS
);
?>
