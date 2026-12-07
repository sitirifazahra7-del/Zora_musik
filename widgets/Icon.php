<?php

declare(strict_types=1);

namespace app\widgets;

use yii\helpers\Html;

/**
 * Kumpulan ikon garis (stroke) untuk tampilan Zora Musik.
 *
 * Semua ikon memakai `currentColor` supaya otomatis mengikuti warna teks,
 * sehingga tema gelap/emas tetap konsisten tanpa perlu gambar atau emoji.
 */
final class Icon
{
    /**
     * Isi SVG per nama ikon.
     *
     * @var array<string, string>
     */
    private const PATHS = [
        'music' => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
        'home' => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5.25 9v11.25h13.5V9"/><path d="M9.75 20.25v-5.5h4.5v5.5"/>',
        'plus' => '<path d="M12 4.5v15M4.5 12h15"/>',
        'arrow-right' => '<path d="M4.5 12h15"/><path d="m13.5 6 6 6-6 6"/>',
        'arrow-left' => '<path d="M19.5 12h-15"/><path d="m10.5 6-6 6 6 6"/>',
        'arrow-up-right' => '<path d="M7 17 17 7"/><path d="M8 7h9v9"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7"/>',
        'sparkle' => '<path d="M12 3.5 13.7 9l5.5 1.7-5.5 1.7L12 18l-1.7-5.6L4.8 10.7 10.3 9 12 3.5Z"/><path d="M18.5 16.5v3M17 18h3"/>',
        'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
        'box' => '<path d="M21 8.5 12 3 3 8.5v7L12 21l9-5.5v-7Z"/><path d="M3.3 8.6 12 13.5l8.7-4.9"/><path d="M12 13.5V21"/>',
        'calendar' => '<rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M16 3v4M8 3v4M3.5 10h17"/>',
        'map-pin' => '<path d="M20 10.5c0 5-8 11-8 11s-8-6-8-11a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10.5" r="2.5"/>',
        'users' => '<path d="M16.5 20v-1.5a3.5 3.5 0 0 0-3.5-3.5H7a3.5 3.5 0 0 0-3.5 3.5V20"/><circle cx="10" cy="8" r="3.5"/><path d="M20.5 20v-1.5a3.5 3.5 0 0 0-2.6-3.4"/><path d="M15.5 4.6a3.5 3.5 0 0 1 0 6.8"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.7 1.7 0 0 0-1.87-.34 1.7 1.7 0 0 0-1 1.56V21a2 2 0 1 1-4 0v-.09a1.7 1.7 0 0 0-1.11-1.56 1.7 1.7 0 0 0-1.87.34l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.7 1.7 0 0 0 .34-1.87 1.7 1.7 0 0 0-1.56-1H3a2 2 0 1 1 0-4h.09a1.7 1.7 0 0 0 1.56-1.11 1.7 1.7 0 0 0-.34-1.87l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.7 1.7 0 0 0 1.87.34h.09a1.7 1.7 0 0 0 1-1.56V3a2 2 0 1 1 4 0v.09a1.7 1.7 0 0 0 1 1.56 1.7 1.7 0 0 0 1.87-.34l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.7 1.7 0 0 0-.34 1.87v.09a1.7 1.7 0 0 0 1.56 1H21a2 2 0 1 1 0 4h-.09a1.7 1.7 0 0 0-1.56 1Z"/>',
        'logout' => '<path d="M15.5 9V6.5A2.5 2.5 0 0 0 13 4H7.5A2.5 2.5 0 0 0 5 6.5v11A2.5 2.5 0 0 0 7.5 20H13a2.5 2.5 0 0 0 2.5-2.5V15"/><path d="M10 12h10"/><path d="m17 9 3 3-3 3"/>',
        'trash' => '<path d="M4 7h16"/><path d="M9.5 7V4.5h5V7"/><path d="m6.5 7 .8 12a2 2 0 0 0 2 1.9h5.4a2 2 0 0 0 2-1.9l.8-12"/><path d="M10 11v6M14 11v6"/>',
        'edit' => '<path d="M4 20h4L19 9a2.8 2.8 0 0 0-4-4L4 16v4Z"/><path d="m13.5 6.5 4 4"/>',
        'upload' => '<path d="M12 16V4"/><path d="M7.5 8.5 12 4l4.5 4.5"/><path d="M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/>',
        'download' => '<path d="M12 4v12"/><path d="M7.5 11.5 12 16l4.5-4.5"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>',
        'alert' => '<path d="M12 4 2.8 19.5h18.4L12 4Z"/><path d="M12 9.5v4.5M12 17h.01"/>',
        'info' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 11v5.5M12 7.8h.01"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m3.5 6.5 8.5 6 8.5-6"/>',
        'user' => '<circle cx="12" cy="8" r="3.5"/><path d="M4.5 20.5a7.5 7.5 0 0 1 15 0"/>',
        'phone' => '<path d="M6.5 3.5h3l1.5 4-2 1.5a12 12 0 0 0 6 6l1.5-2 4 1.5v3a2 2 0 0 1-2.2 2A17 17 0 0 1 4.5 5.7a2 2 0 0 1 2-2.2Z"/>',
        'message' => '<path d="M20.5 12a8 8 0 0 1-8 8H4l1.8-3.2A8 8 0 1 1 20.5 12Z"/><path d="M8.5 12h.01M12 12h.01M15.5 12h.01"/>',
        'speaker' => '<rect x="4" y="5" width="16" height="14" rx="3"/><circle cx="12" cy="12" r="3.2"/><path d="M9 8.4h.01M15 15.6h.01"/>',
        'headphones' => '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="13" width="4" height="7" rx="1.6"/><rect x="17" y="13" width="4" height="7" rx="1.6"/>',
        'mic' => '<rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5.5 11a6.5 6.5 0 0 0 13 0"/><path d="M12 17.5V21M8.5 21h7"/>',
        'guitar' => '<ellipse cx="9" cy="15" rx="5" ry="5.5" transform="rotate(-40 9 15)"/><path d="M12.2 11.8 21 3"/><path d="M8 14.5h.01M10.5 17h.01"/>',
        'piano' => '<rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="M8 5v9M12 5v9M16 5v9M3 14h18"/>',
        'party' => '<path d="M4.5 19.5 9 7l8 8-12.5 4.5Z"/><path d="M14 3.5v2.2M19 6l-1.5 1.5M21 11h-2.2M15.5 13.5 19 10"/>',
        'disc' => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="2.5"/><path d="M12 3.5v2M12 18.5v2"/>',
        'ticket' => '<path d="M3 8.5V6a1.5 1.5 0 0 1 1.5-1.5h15A1.5 1.5 0 0 1 21 6v2.5a3.5 3.5 0 0 0 0 7V18a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18v-2.5a3.5 3.5 0 0 0 0-7Z"/><path d="M14 4.5v15"/>',
        'play' => '<circle cx="12" cy="12" r="8.5"/><path d="M10 8.5 16 12l-6 3.5v-7Z"/>',
        'wave' => '<path d="M4 10v4M8 6v12M12 8v8M16 4v16M20 9v6"/>',
        'search' => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
    ];

    /**
     * Render satu ikon sebagai SVG inline.
     *
     * @param string $name Nama ikon (lihat daftar di kelas ini).
     * @param string $class Kelas CSS untuk elemen SVG.
     * @param string $stroke Tebal garis.
     */
    public static function svg(string $name, string $class = 'w-4 h-4', string $stroke = '1.7'): string
    {
        $body = self::PATHS[$name] ?? self::PATHS['music'];

        return '<svg class="' . Html::encode($class) . '" viewBox="0 0 24 24" fill="none"'
            . ' stroke="currentColor" stroke-width="' . Html::encode($stroke) . '"'
            . ' stroke-linecap="round" stroke-linejoin="round"'
            . ' aria-hidden="true" focusable="false">' . $body . '</svg>';
    }
}
