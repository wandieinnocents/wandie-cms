<?php

namespace App\Services\Api;

use App\Models\User;

/**
 * Turns created_by / updated_by ids into { id, name } for API responses. Never
 * more than that: content endpoints are public. Names are kept for the current
 * request only; load() fetches a whole list's users with one query.
 */
class RecordUsers
{
    public const FIELDS = ['created_by', 'updated_by'];

    private const CACHE = 'api.record_users';

    /** @return array{id: int, name: string|null}|null null: nobody signed in saved it, e.g. a public form */
    public static function present(mixed $id): ?array
    {
        if (! $id) {
            return null;
        }
        self::load([$id]);

        return ['id' => (int) $id, 'name' => self::names()[(int) $id] ?? null];
    }

    /** @param  iterable<object>  $records */
    public static function loadFor(iterable $records): void
    {
        $ids = [];
        foreach ($records as $record) {
            foreach (self::FIELDS as $field) {
                $ids[] = $record->{$field} ?? null;
            }
        }
        self::load($ids);
    }

    private static function load(array $ids): void
    {
        $names = self::names();
        $missing = array_values(array_diff(array_unique(array_map('intval', array_filter($ids))), array_keys($names)));
        if ($missing === []) {
            return;
        }

        // Removed users are still named: they did create the record.
        $found = User::withTrashed()->whereIn('id', $missing)->get(['id', 'first_name', 'last_name'])
            ->mapWithKeys(fn (User $user) => [$user->id => trim($user->first_name.' '.$user->last_name) ?: null])->all();

        request()->attributes->set(self::cacheKey(), $names + $found + array_fill_keys($missing, null));
    }

    /** @return array<int, string|null> */
    private static function names(): array
    {
        return request()->attributes->get(self::cacheKey(), []);
    }

    /** Per site: user ids mean someone else on another tenant. */
    private static function cacheKey(): string
    {
        return self::CACHE.'.'.(tenant('id') ?? 'central');
    }
}
