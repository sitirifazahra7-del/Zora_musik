<?php

use yii\db\Migration;

/**
 * Replaces public package offerings while keeping previously booked packages for order history.
 */
// phpcs:ignore Squiz.Classes.ValidClassName.NotPascalCase -- Yii migration IDs follow a required filename convention.
class m261024_010000_replace_package_catalog extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn(
            '{{%paket}}',
            'is_active',
            $this->boolean()->notNull()->defaultValue(true),
        );
        $this->update('{{%paket}}', ['is_active' => false]);

        $this->batchInsert(
            '{{%paket}}',
            ['nama_paket', 'harga', 'deskripsi', 'is_active'],
            [
                [
                    'Band',
                    6000000,
                    implode("\n", [
                        'Soundsystem lengkap',
                        'Drummer',
                        'Bassist',
                        'Gitaris',
                        'Keyboardis',
                        'Saxophone',
                        '2 orang vokalis',
                    ]),
                    true,
                ],
                [
                    'Acoustic',
                    5000000,
                    implode("\n", [
                        'Soundsystem lengkap',
                        'Drummer',
                        'Gitaris',
                        'Keyboardis',
                        '2 orang vokalis',
                    ]),
                    true,
                ],
                [
                    'Orgen Tunggal & Saxophone',
                    3500000,
                    implode("\n", [
                        'Soundsystem lengkap',
                        'Keyboardis',
                        'Saxophone',
                        '2 orang vokalis',
                    ]),
                    true,
                ],
                [
                    'Orgen Tunggal',
                    3000000,
                    implode("\n", [
                        'Soundsystem lengkap',
                        'Keyboardis',
                        '2 orang vokalis',
                    ]),
                    true,
                ],
                [
                    'Soundsystem Band',
                    2500000,
                    implode("\n", [
                        'Paket soundsystem untuk format band',
                    ]),
                    true,
                ],
                [
                    'Soundsystem Orgen',
                    1500000,
                    implode("\n", [
                        'Paket soundsystem untuk format orgen',
                    ]),
                    true,
                ],
                [
                    'Soundsystem Mini',
                    1000000,
                    implode("\n", [
                        'Paket soundsystem mini',
                    ]),
                    true,
                ],
                [
                    'KIM',
                    2000000,
                    implode("\n", [
                        'Penyanyi KIM',
                        '300 kupon',
                        'Keyboardis',
                        '1 kotak spidol',
                    ]),
                    true,
                ],
            ],
        );
    }

    public function safeDown(): void
    {
        throw new \yii\db\IrreversibleMigration(
            'New catalog packages may already be referenced by orders; restore from a database backup instead.',
        );
    }
}
