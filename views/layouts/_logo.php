<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var int $height Tinggi mark logo dalam piksel. */
/** @var bool $wordmark Tampilkan tulisan ZORA MUSIK di samping mark. */
/** @var string $class Kelas tambahan untuk pembungkus logo. */

use yii\helpers\Html;

$height = $height ?? 36;
$wordmark = $wordmark ?? true;
$class = $class ?? '';
?>
<span class="zora-logo <?= Html::encode($class) ?>">
    <img src="<?= Yii::getAlias('@web') ?>/images/zora-mark.svg"
         alt=""
         class="zora-logo-mark"
         height="<?= (int)$height ?>"
         style="height: <?= (int)$height ?>px; width: auto;"
         aria-hidden="true">
    <?php if ($wordmark): ?>
        <span class="zora-logo-text">
            Zora <span class="zora-logo-sub">Musik</span>
        </span>
    <?php endif ?>
</span>
