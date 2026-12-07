<?php

use app\widgets\Icon;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Paket $model */

$this->title = 'Tambah Paket — Zora Admin';
?>
<div class="paket-create">
    <a href="<?= Url::to(['index']) ?>" class="catalog-back-link">
        <?= Icon::svg('arrow-left', 'zora-inline-icon') ?> Balik ke katalog
    </a>

    <header class="zora-page-head zora-page-head--compact">
        <span class="zora-eyebrow">Ruang admin</span>
        <h1>Tambah paket musik</h1>
        <p>Susun paket baru dengan informasi yang jelas supaya pelanggan mudah memilih.</p>
    </header>

    <?= $this->render('_form', ['model' => $model]) ?>
</div>
