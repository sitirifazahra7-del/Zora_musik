<?php

use app\widgets\Icon;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Paket $model */

$this->title = 'Ubah Paket — Zora Admin';
?>
<div class="paket-update">
    <a href="<?= Url::to(['index']) ?>" class="catalog-back-link">
        <?= Icon::svg('arrow-left', 'zora-inline-icon') ?> Balik ke katalog
    </a>

    <header class="zora-page-head zora-page-head--compact">
        <span class="zora-eyebrow">Ruang admin</span>
        <h1>Ubah <?= Html::encode($model->nama_paket) ?></h1>
        <p>Perbarui harga, isi paket, atau status tampilnya di katalog.</p>
    </header>

    <?= $this->render('_form', ['model' => $model]) ?>
</div>
