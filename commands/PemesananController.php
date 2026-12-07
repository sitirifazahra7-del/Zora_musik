<?php

declare(strict_types=1);

namespace app\commands;

use app\models\Pemesanan;
use yii\console\Controller;
use yii\console\ExitCode;

class PemesananController extends Controller
{
    public function actionExpirePayments(): int
    {
        $cancelledCount = Pemesanan::cancelExpiredPaymentOrders();
        $this->stdout("Pesanan kedaluwarsa yang dibatalkan: {$cancelledCount}\n");

        return ExitCode::OK;
    }
}
