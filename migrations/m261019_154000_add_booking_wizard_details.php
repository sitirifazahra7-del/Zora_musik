<?php

use yii\db\Migration;

/**
 * Adds booking details used by the multi-step reservation form.
 */
class m261019_154000_add_booking_wizard_details extends Migration
{
    public function safeUp()
    {
        $this->addColumn('{{%pemesanan}}', 'waktu_mulai', $this->time()->null());
        $this->addColumn('{{%pemesanan}}', 'durasi_jam', $this->smallInteger()->null());
        $this->addColumn('{{%pemesanan}}', 'nama_acara', $this->string(150)->null());
        $this->addColumn('{{%pemesanan}}', 'jenis_pembayaran_awal', $this->string(16)->notNull()->defaultValue('DP'));
    }

    public function safeDown()
    {
        $this->dropColumn('{{%pemesanan}}', 'jenis_pembayaran_awal');
        $this->dropColumn('{{%pemesanan}}', 'nama_acara');
        $this->dropColumn('{{%pemesanan}}', 'durasi_jam');
        $this->dropColumn('{{%pemesanan}}', 'waktu_mulai');
    }
}
