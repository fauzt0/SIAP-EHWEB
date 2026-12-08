<?php

declare(strict_types=1);

namespace App\Libraries\PluginSystem;

use CodeIgniter\Shield\Entities\User;

/**
 * Normaliza tabs de offcanvas y widgets del dashboard (PLUGIN-000b).
 * Los callbacks deben devolver una lista de slots; lo inválido se descarta.
 */
final class PluginSlotCollector
{
    /** @var list<int> */
    private const WIDGET_COLS = [3, 4, 6, 12];

    /**
     * @return list<array{id:string,title:string,html:string,icon:string,order:int,permission:?string,col:int}>
     */
    public static function tabs(string $hook, mixed ...$args): array
    {
        return self::normalize(PluginHookRegistry::doActionCollect($hook, ...$args), false);
    }

    /**
     * @return list<array{id:string,title:string,html:string,icon:string,order:int,permission:?string,col:int}>
     */
    public static function widgets(?User $user): array
    {
        return self::normalize(PluginHookRegistry::doActionCollect('dashboard.widgets', $user), true);
    }

    /**
     * @param list<mixed>|array<string,mixed> $raw
     * @return list<array{id:string,title:string,html:string,icon:string,order:int,permission:?string,col:int}>
     */
    public static function normalize(array $raw, bool $asWidget): array
    {
        $items = [];
        foreach (self::flatten($raw) as $item) {
            $slot = self::one($item, $asWidget);
            if ($slot === null) {
                continue;
            }
            if ($slot['permission'] !== null && ! self::userCan($slot['permission'])) {
                continue;
            }
            $items[] = $slot;
        }

        usort($items, static fn (array $a, array $b): int => $a['order'] <=> $b['order']);

        $seen = [];
        foreach ($items as $i => $item) {
            $id = $item['id'];
            if (isset($seen[$id])) {
                $items[$i]['id'] = $id . '-' . ($i + 1);
            }
            $seen[$items[$i]['id']] = true;
        }

        return array_values($items);
    }

    /**
     * @param list<mixed>|array<string,mixed> $raw
     * @return list<array<string,mixed>>
     */
    private static function flatten(array $raw): array
    {
        if ($raw === []) {
            return [];
        }
        if (self::looksLikeSlot($raw)) {
            return [$raw];
        }

        $out = [];
        foreach ($raw as $item) {
            if (! is_array($item)) {
                continue;
            }
            if (self::looksLikeSlot($item)) {
                $out[] = $item;
                continue;
            }
            foreach ($item as $inner) {
                if (is_array($inner) && self::looksLikeSlot($inner)) {
                    $out[] = $inner;
                }
            }
        }

        return $out;
    }

    /** @param array<string,mixed> $item */
    private static function looksLikeSlot(array $item): bool
    {
        return array_key_exists('title', $item)
            || array_key_exists('html', $item)
            || array_key_exists('id', $item);
    }

    /**
     * @param array<string,mixed> $item
     * @return array{id:string,title:string,html:string,icon:string,order:int,permission:?string,col:int}|null
     */
    private static function one(array $item, bool $asWidget): ?array
    {
        $title = trim((string) ($item['title'] ?? ''));
        $html  = (string) ($item['html'] ?? '');
        if ($title === '' || $html === '') {
            return null;
        }

        $id = (string) ($item['id'] ?? '');
        if (preg_match('/^[a-zA-Z][a-zA-Z0-9_-]{0,63}$/', $id) !== 1) {
            $id = 'slot' . substr(sha1($title), 0, 8);
        }

        $icon = (string) ($item['icon'] ?? '');
        if (preg_match('/^fa-[a-z0-9-]+$/', $icon) !== 1) {
            $icon = '';
        }

        $permission = isset($item['permission']) ? trim((string) $item['permission']) : '';
        $col        = 6;
        if ($asWidget) {
            $asked = (int) ($item['col'] ?? 6);
            $col   = in_array($asked, self::WIDGET_COLS, true) ? $asked : 6;
        }

        return [
            'id'         => $id,
            'title'      => $title,
            'html'       => $html,
            'icon'       => $icon,
            'order'      => (int) ($item['order'] ?? 10),
            'permission' => $permission === '' ? null : $permission,
            'col'        => $col,
        ];
    }

    private static function userCan(string $permission): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can($permission);
    }
}
