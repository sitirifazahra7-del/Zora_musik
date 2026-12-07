<?php

use yii\db\Migration;

/**
 * Tracks whether an administrator has approved a reservation.
 */
class m261023_163000_add_admin_confirmation_to_pemesanan extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn(
            '{{%pemesanan}}',
            'admin_confirmed',
            $this->boolean()->notNull()->defaultValue(true),
        );
    }

    public function safeDown(): void
    {
        $this->dropColumn('{{%pemesanan}}', 'admin_confirmed');
    }
}
