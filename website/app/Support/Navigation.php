<?php

namespace App\Support;

/**
 * Resolves the header navigation defined in config/navigation.php into ready-to-render
 * entries: absolute URLs, active-trail flags, unique ids and ARIA labels.
 *
 * Hybrid pattern:
 *  - desktop: mega menus / dropdowns anchored under the sticky, non-scrolling header
 *  - mobile: one off-canvas drawer where every entry is an exclusive accordion
 */
class Navigation
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function main(): array
    {
        // Absolute URLs so active-state checks never depend on APP_URL.
        $current = url()->current();
        $entries = config('navigation.nav', []);

        // Preview hook (?preview-nav=Program) renders one panel open for QA/screenshots.
        $preview = (string) request()->query('preview-nav', '');
        if ($preview === '1') {
            $preview = 'Mengenal SABar';
        }
        foreach ($entries as &$entry) {
            $entry['force_open'] = $preview !== '' && strcasecmp($entry['label'], $preview) === 0;
        }
        unset($entry);
        view()->share('previewDrawer', (string) request()->query('preview-drawer', ''));
        $used = [];

        return array_values(array_map(function (array $entry, int $index) use ($current, &$used) {
            return self::prepare($entry, 'nav-' . $index, $current, $used);
        }, $entries, array_keys($entries)));
    }

    /**
     * @param  array<string, mixed>  $entry
     * @param  array<string, true>  $used
     * @return array<string, mixed>
     */
    private static function prepare(array $entry, string $id, string $current, array &$used): array
    {
        $entry['id'] = $id;
        $entry['panel_id'] = $id . '-panel';
        $entry['group'] = (bool) ($entry['group'] ?? false);
        $entry['pattern'] = (string) ($entry['pattern'] ?? 'dropdown');
        $entry['href'] = self::href($entry);
        $entry['is_active'] = false;

        if (isset($entry['hub'])) {
            $entry['hub'] = self::link($entry['hub'], $id . '-hub', $current, $used);
            $entry['is_active'] = $entry['is_active'] || $entry['hub']['is_active'];
        }

        if (isset($entry['links'])) {
            $entry['links'] = array_map(
                fn (array $link, int $i) => self::link($link, $id . '-link-' . $i, $current, $used),
                $entry['links'],
                array_keys($entry['links'])
            );
            $entry['link_columns'] = self::splitColumns($entry['links']);
            $entry['is_active'] = $entry['is_active'] || self::anyActive($entry['links']);
        }

        foreach (['columns', 'tabs'] as $key) {
            if (! isset($entry[$key])) {
                continue;
            }
            $entry[$key] = array_map(function (array $group, int $i) use ($id, $key, $current, &$used) {
                $group['id'] = $id . '-' . $key . '-' . $i;
                $group['links'] = array_map(
                    fn (array $link, int $j) => self::link($link, $group['id'] . '-link-' . $j, $current, $used),
                    $group['links'],
                    array_keys($group['links'])
                );
                if (isset($group['note'])) {
                    $group['note'] = self::link($group['note'], $group['id'] . '-note', $current, $used);
                }
                $group['is_active'] = self::anyActive($group['links'])
                    || (isset($group['note']) && $group['note']['is_active']);

                return $group;
            }, $entry[$key], array_keys($entry[$key]));
            $entry['is_active'] = $entry['is_active'] || self::anyActive($entry[$key]);
        }

        // Top-level item points at its own section: mark it current on exact match.
        if (! $entry['group'] && rtrim($entry['href'], '/') === rtrim($current, '/')) {
            $entry['is_active'] = true;
        }

        return $entry;
    }

    /**
     * @param  array<string, mixed>  $link
     * @param  array<string, true>  $used  identifier registry (keeps ids unique)
     * @return array<string, mixed>
     */
    private static function link(array $link, string $id, string $current, array &$used): array
    {
        $unique = $id;
        $n = 1;
        while (isset($used[$unique])) {
            $unique = $id . '-' . $n++;
        }
        $used[$unique] = true;

        $link['id'] = $unique;
        $link['href'] = self::href($link);
        $link['is_active'] = rtrim($link['href'], '/') === rtrim($current, '/');

        return $link;
    }

    /**
     * @param  array<string, mixed>  $entry
     */
    private static function href(array $entry): string
    {
        if (isset($entry['route'])) {
            return url()->route(...(array) $entry['route']);
        }

        return url($entry['path'] ?? '/');
    }

    /**
     * @param  array<int, array<string, mixed>>  $links
     */
    private static function anyActive(array $items): bool
    {
        foreach ($items as $item) {
            if (! empty($item['is_active'])) {
                return true;
            }
            if (isset($item['links']) && is_array($item['links']) && self::anyActive($item['links'])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Split flat link lists into two balanced columns for compact dropdowns.
     *
     * @param  array<int, array<string, mixed>>  $links
     * @return array<int, array<int, array<string, mixed>>>
     */
    private static function splitColumns(array $links): array
    {
        if (count($links) < 4) {
            return [$links];
        }

        $half = (int) ceil(count($links) / 2);

        return [array_slice($links, 0, $half), array_slice($links, $half)];
    }
}
