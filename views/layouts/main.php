<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $content */

use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\helpers\Html;

$this->render('_head');
$hideSiteChrome = $this->params['hideSiteChrome'] ?? false;
$hideFlashAlerts = $this->params['hideFlashAlerts'] ?? false;
$dashboardLayout = $this->params['dashboardLayout'] ?? false;
$fullScreenHome = $this->params['fullScreenHome'] ?? false;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="min-h-full" data-bs-theme="dark">
<head>
    <?php $this->head() ?>
    <title><?= Html::encode($this->title) ?></title>

    <!-- Google Fonts: Playfair Display + Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ── Base: Plus Jakarta Sans sebagai font utama seluruh website ── */
        *, *::before, *::after {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important;
        }
        html, body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important;
            background-color: #080706;
            color: #f3efe6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, .zora-section-title {
            font-family: 'Playfair Display', Georgia, serif !important;
            letter-spacing: -0.015em;
        }

        h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important;
            letter-spacing: -0.02em;
        }

        p, a, span, button, input, select, textarea, label,
        nav, .navbar, .btn {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important;
        }

        /* ── Tombol: Plus Jakarta Sans Semibold ── */
        button, .btn, [type="submit"], [type="button"] {
            font-weight: 600;
        }

        /* ── Playfair Display KHUSUS judul utama, logo, atau tulisan branding Zora Musik ── */
        .zora-hero-title,
        .zora-hero-title *,
        .zora-logo-text,
        .zora-logo-text *,
        .zora-branding,
        .font-branding {
            font-family: 'Playfair Display', Georgia, serif !important;
        }
        #main {
            flex: 1 0 auto;
            padding-top: 80px;
            display: flex;
            flex-direction: column;
        }
        #main > .container,
        #main > .container-fluid {
            flex: 1 0 auto;
            display: flex;
            flex-direction: column;
        }
        #footer {
            flex-shrink: 0;
            position: relative;
            z-index: 10;
        }
        ::selection {
            background-color: #c5a34f;
            color: #080706;
        }
        .form-control:focus, .form-select:focus {
            border-color: #c5a34f !important;
            box-shadow: 0 0 0 0.15rem rgba(197, 163, 79, 0.25) !important;
        }

        /* Override Tailwind .collapse { visibility: collapse } conflict with Bootstrap navbar */
        @media (min-width: 768px) {
            .navbar-expand-md .navbar-collapse.collapse,
            .navbar-expand-md .navbar-collapse {
                display: flex !important;
                visibility: visible !important;
                flex-basis: auto !important;
            }
            .navbar-expand-md .navbar-toggler {
                display: none !important;
            }
        }
        @media (max-width: 767.98px) {
            .navbar-collapse.collapse:not(.show) {
                display: none !important;
            }
            .navbar-collapse.collapse.show {
                display: block !important;
                visibility: visible !important;
            }
        }
    </style>
</head>
<body class="bg-black text-neutral-100">
<?php $this->beginBody() ?>

<?php if (!$hideSiteChrome): ?>
    <?= $this->render('_header') ?>
<?php endif ?>

<main id="main" role="main" class="<?= $dashboardLayout ? 'dashboard-layout' : '' ?><?= $fullScreenHome ? ' home-fullscreen-layout' : '' ?>"<?= $hideSiteChrome && !$dashboardLayout ? ' style="padding-top: 1.5rem;"' : '' ?>>
    <div class="<?= $dashboardLayout ? 'container-fluid dashboard-layout-container' : ($fullScreenHome ? 'container-fluid home-fullscreen-container' : 'container py-4') ?>">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget([
                'links' => $this->params['breadcrumbs'],
                'options' => ['class' => 'bg-transparent border-b border-neutral-900 rounded-none px-0 py-2.5 mb-6 text-xs'],
            ]) ?>
        <?php endif ?>
        <?php if (!$hideFlashAlerts): ?>
            <?= Alert::widget() ?>
        <?php endif ?>
        <?= $content ?>
    </div>
</main>

<?php if (!$hideSiteChrome): ?>
    <?= $this->render('_footer') ?>
    <?php $isAdminLayout = !Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin(); ?>
    <?php if (!$isAdminLayout): ?>
        <a href="https://wa.me/6285363359977?text=<?= rawurlencode('Halo admin Zora Musik, saya ingin tanya ketersediaan jadwal dan paket hiburan musik.') ?>"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Konsultasi cepat via WhatsApp"
           class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-40 inline-flex items-center gap-2 px-3.5 py-2.5 sm:px-4 sm:py-3 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white text-xs sm:text-sm font-semibold shadow-xl border border-emerald-400/30 transition">
            <svg class="w-4 h-4 sm:w-5 sm:h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M20.5 11.7a8.5 8.5 0 0 1-12.6 7.4L3 20.5l1.4-4.7a8.5 8.5 0 1 1 16.1-4.1Z"/>
                <path d="M8.5 8.3c.4-.8.8-.8 1.2-.8h.4c.2 0 .4.1.5.4l.8 1.9c.1.3.1.5-.1.7l-.6.7c-.2.2-.2.4-.1.6.4.8 1.2 1.6 2 2 .2.1.4.1.6-.1l.8-.9c.2-.2.4-.3.7-.2l1.8.9c.3.1.4.3.4.5 0 .3-.2 1.1-.7 1.5-.5.5-1.2.7-2 .6-1.1-.2-2.5-.8-3.8-2-1.3-1.2-2.2-2.6-2.5-3.7-.3-.9 0-1.7.6-2.1Z"/>
            </svg>
            <span class="hidden sm:inline">Tanya via WhatsApp</span>
        </a>
    <?php endif ?>
<?php endif ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
