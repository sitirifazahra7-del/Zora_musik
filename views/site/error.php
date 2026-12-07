<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use app\widgets\Icon;
use yii\helpers\Html;
use yii\web\HttpException;

$this->title = $name;
$statusCode = $exception instanceof HttpException ? $exception->statusCode : 500;
$isNotFound = (int)$statusCode === 404;
?>
<div class="site-error">
    <div class="zora-error-card">
        <img src="<?= Yii::getAlias('@web') ?>/images/zora-mark.svg" alt="" class="zora-error-mark" aria-hidden="true">

        <div class="zora-error-code"><?= Html::encode((string)$statusCode) ?></div>
        <h1><?= $isNotFound ? 'Halaman ini tidak ada di panggung kami.' : 'Ada sedikit gangguan di backstage.' ?></h1>
        <p class="zora-error-message">
            <?= $isNotFound
                ? 'Mungkin tautannya sudah berubah atau salah ketik. Yuk kembali dan cari dari awal.'
                : Html::encode($message) ?>
        </p>

        <?php if (!$isNotFound): ?>
            <p class="zora-error-note">Kalau masalah ini berulang, silakan hubungi tim Zora Musik.</p>
        <?php endif ?>

        <div class="zora-error-actions">
            <a href="<?= Yii::$app->homeUrl ?>" class="zora-btn zora-btn--gold">
                <?= Icon::svg('arrow-left', 'zora-btn-icon') ?> Kembali ke beranda
            </a>
            <a href="<?= Yii::$app->urlManager->createUrl(['/site/contact']) ?>" class="zora-btn zora-btn--ghost">Hubungi kami</a>
        </div>
    </div>
</div>
