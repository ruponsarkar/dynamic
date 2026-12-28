<?php

namespace App\Support;

/**
 * How a journal's cover is drawn: an uploaded photo, or a designed one when there is none (see config/brand.php).
 */
class JournalCover
{
    private const ART = [
        'matrix' => '/multidisciplin|interdisciplin/i',
        'life' => '/agricult|biotech|veterinar|botan|plant|environment|ecolog|biolog/i',
        'health' => '/medic|health|clinic|pharma|nurs|dental|surg/i',
        'arts' => '/\barts?\b|humanit|social|educat|literat|histor|law|language/i',
    ];

    /** @return array{photo: ?string, lead: string, name: string, art: string} */
    public static function describe($journal): array
    {
        $photo = in_array($journal->photo, config('brand.retired_covers', []), true) ? null : $journal->photo;
        $name = trim((string) $journal->j_name);
        $prefix = (string) config('brand.cover_drop_prefix');
        if ($prefix !== '' && stripos($name, $prefix) === 0) {
            $name = trim(substr($name, strlen($prefix)));
        }

        $lead = '';
        if (preg_match('/^((?:international |indian )?journal (?:of|for|in))\s+(.+)$/i', $name, $parts)) {
            [, $lead, $name] = $parts;
        }

        $art = 'matrix';
        foreach (self::ART as $candidate => $subjects) {
            if (preg_match($subjects, $name)) {
                $art = $candidate;
                break;
            }
        }

        return ['photo' => $photo ?: null, 'lead' => $lead, 'name' => $name, 'art' => $art];
    }
}
