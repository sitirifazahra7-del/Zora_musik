<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Paket $model */
/** @var yii\widgets\ActiveForm $form */
$isUpdate = !$model->isNewRecord;
?>

<div class="zora-admin-form zora-form">
    <?php $form = ActiveForm::begin([
        'options' => [
            'class' => 'zora-form',
            'enctype' => 'multipart/form-data',
        ],
    ]); ?>

    <div class="zora-form-section">
        <span class="zora-eyebrow"><?= $isUpdate ? 'Perbarui paket' : 'Paket baru' ?></span>
        <h2>Informasi paket</h2>
        <p class="zora-form-hint">Data ini yang akan tampil di katalog pelanggan.</p>

        <?= $form->field($model, 'nama_paket')->textInput([
            'maxlength' => true,
            'class' => 'form-control',
            'placeholder' => 'Contoh: Acoustic Trio',
        ])->label('Nama paket', ['class' => 'zora-label']) ?>

        <?= $form->field($model, 'harga')->textInput([
            'maxlength' => true,
            'class' => 'form-control',
            'placeholder' => 'Contoh: 2500000',
        ])->label('Harga per acara (Rp)', ['class' => 'zora-label']) ?>

        <?= $form->field($model, 'deskripsi')->textarea([
            'rows' => 6,
            'class' => 'form-control',
            'placeholder' => "Tulis satu fasilitas per baris, contoh:\n3 personel akustik\nSound system 2000 watt\n2 jam penampilan",
        ])->label('Isi paket', ['class' => 'zora-label']) ?>

        <?php
        $currentImageUrl = null;
        if (!empty($model->gambar)) {
            if (file_exists(Yii::getAlias('@webroot/images/paket/' . $model->gambar))) {
                $currentImageUrl = Yii::getAlias('@web/images/paket/' . $model->gambar);
            } elseif (file_exists(Yii::getAlias('@webroot/images/' . $model->gambar))) {
                $currentImageUrl = Yii::getAlias('@web/images/' . $model->gambar);
            } elseif (file_exists(Yii::getAlias('@webroot/uploads/' . $model->gambar))) {
                $currentImageUrl = Yii::getAlias('@web/uploads/' . $model->gambar);
            }
        }
        ?>
        <div class="mb-4">
            <?= $form->field($model, 'imageFile')->fileInput([
                'accept' => '.jpg,.jpeg,.png,.webp,image/*',
                'class' => 'form-control',
                'id' => 'paket-image-input',
            ])->label('Upload foto paket (JPG, PNG, WEBP, maks. 5 MB)', ['class' => 'zora-label']) ?>

            <div id="paket-image-preview-wrap" class="<?= $currentImageUrl ? '' : 'hidden ' ?>mt-3">
                <p class="zora-form-hint mb-2">Preview foto paket:</p>
                <img id="paket-image-preview"
                     src="<?= $currentImageUrl ? Html::encode($currentImageUrl) : '' ?>"
                     alt="Preview foto paket"
                     class="rounded-xl border border-neutral-800 object-cover"
                     style="width: 100%; max-width: 280px; height: 170px;">
            </div>
        </div>

        <div class="zora-checkbox-field">
            <?= $form->field($model, 'is_active')->checkbox(['class' => 'form-check-input'])->label('Paket aktif dan bisa dipesan') ?>
        </div>
    </div>

    <details class="zora-form-advanced">
        <summary>Pengaturan lanjutan</summary>
        <div class="zora-form-grid">
            <?= $form->field($model, 'gambar')->textInput([
                'maxlength' => true,
                'class' => 'form-control',
                'placeholder' => 'Nama file gambar di folder web/uploads (opsional)',
            ])->label('Nama file gambar (opsional)', ['class' => 'zora-label']) ?>
            <?= $form->field($model, 'created_at')->textInput(['class' => 'form-control'])->label('Dibuat pada', ['class' => 'zora-label']) ?>
            <?= $form->field($model, 'updated_at')->textInput(['class' => 'form-control'])->label('Diperbarui pada', ['class' => 'zora-label']) ?>
        </div>
    </details>

    <div class="zora-form-actions">
        <?= Html::a('Batal', ['index'], ['class' => 'zora-btn zora-btn--ghost']) ?>
        <?= Html::submitButton($isUpdate ? 'Simpan perubahan' : 'Simpan paket', ['class' => 'zora-btn zora-btn--gold']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<script>
document.getElementById('paket-image-input')?.addEventListener('change', function(e) {
    const file = e.target.files && e.target.files[0];
    const wrap = document.getElementById('paket-image-preview-wrap');
    const img = document.getElementById('paket-image-preview');
    if (!file || !wrap || !img) return;
    const reader = new FileReader();
    reader.onload = function(ev) {
        img.src = ev.target.result;
        wrap.classList.remove('hidden');
    };
    reader.readAsDataURL(file);
});
</script>
