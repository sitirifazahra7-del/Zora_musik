<?php

use yii\db\Migration;

class m261109_222000_add_booking_rating_and_closed_dates extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn('{{%pemesanan}}', 'rating', $this->smallInteger()->null());
        $this->addColumn('{{%pemesanan}}', 'ulasan', $this->text()->null());

        $this->createTable('{{%tanggal_nonaktif}}', [
            'tanggal' => $this->date()->notNull(),
            'alasan' => $this->string(255)->null(),
            'created_at' => $this->timestamp()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'PRIMARY KEY (tanggal)',
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%tanggal_nonaktif}}');
        $this->dropColumn('{{%pemesanan}}', 'ulasan');
        $this->dropColumn('{{%pemesanan}}', 'rating');
    }
}
