<?php

use yii\db\Migration;

class m261109_233000_add_payment_deadline_to_pemesanan extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn(
            '{{%pemesanan}}',
            'batas_pembayaran',
            $this->dateTime()->null(),
        );
    }

    public function safeDown(): void
    {
        $this->dropColumn('{{%pemesanan}}', 'batas_pembayaran');
    }
}
