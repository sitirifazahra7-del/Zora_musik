<?php

declare(strict_types=1);

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property string $tanggal
 * @property string|null $alasan
 * @property string $created_at
 */
class TanggalNonaktif extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%tanggal_nonaktif}}';
    }

    public function rules(): array
    {
        return [
            [['tanggal'], 'required'],
            [['tanggal'], 'date', 'format' => 'php:Y-m-d'],
            [['alasan'], 'string', 'max' => 255],
            [['tanggal'], 'unique'],
        ];
    }
}
