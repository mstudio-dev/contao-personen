<?php

declare(strict_types=1);

namespace Mstudio\ContaoPersonenBundle\Person;

use Contao\StringUtil;

/**
 * Bereitet die im Modul freigegebenen Kontaktfelder aus tl_member für die Templates auf.
 */
final class ContactData
{
    /**
     * Erlaubte Felder in Ausgabereihenfolge. Andere Spalten werden nie geladen.
     */
    public const FIELDS = ['phone', 'mobile', 'fax', 'email', 'website'];

    /**
     * @return list<string>
     */
    public static function getEnabledFields(mixed $setting): array
    {
        return array_values(array_intersect(self::FIELDS, StringUtil::deserialize($setting, true)));
    }

    /**
     * @param list<string> $fields
     *
     * @return array<string, array{value: string, href: string}>
     */
    public static function fromRow(array $row, array $fields): array
    {
        $contact = [];

        foreach ($fields as $field) {
            $value = trim((string) ($row[$field] ?? ''));

            if ('' === $value) {
                continue;
            }

            $href = match ($field) {
                'phone', 'mobile', 'fax' => self::getPhoneHref($value),
                'email' => 'mailto:' . $value,
                'website' => self::getWebsiteHref($value),
            };

            if ('website' === $field) {
                // Unerlaubte Protokolle (z. B. javascript:) gar nicht erst ausgeben
                if ('' === $href) {
                    continue;
                }

                $value = rtrim((string) preg_replace('~^https?://~i', '', $value), '/');
            }

            $contact[$field] = ['value' => $value, 'href' => $href];
        }

        return $contact;
    }

    private static function getPhoneHref(string $value): string
    {
        // "+49 (0)871" => "+49871"
        if (str_starts_with($value, '+') || str_starts_with($value, '00')) {
            $value = str_replace('(0)', '', $value);
        }

        $number = preg_replace('/(?!^\+)\D/', '', $value);

        return '' === $number ? '' : 'tel:' . $number;
    }

    private static function getWebsiteHref(string $value): string
    {
        if (preg_match('~^https?://~i', $value)) {
            return $value;
        }

        return preg_match('~^[a-z][a-z0-9+.-]*:~i', $value) ? '' : 'https://' . ltrim($value, '/');
    }
}
