<?php

use yii\db\Migration;

/**
 * Stores the selected payment method for each reservation.
 */
class m261109_215600_add_payment_method_to_pemesanan extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn(
            '{{%pemesanan}}',
            'metode_pembayaran',
            $this->string(20)->notNull()->defaultValue('transfer_bank'),
        );
    }

    public function safeDown(): void
    {
        $this->dropColumn('{{%pemesanan}}', 'metode_pembayaran');
    }
}
