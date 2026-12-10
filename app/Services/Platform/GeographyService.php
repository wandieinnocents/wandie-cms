<?php

namespace App\Services\Platform;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Shared geography reference data in the central database:
 * countries | districts > counties > sub_counties > parishes > villages.
 *
 * Used by the platform console (GeographyController), the platform API
 * (/api/platform/v1/geography) and the read-only tenant API (/api/v1/geography).
 */
class GeographyService
{
    public const TYPES = [
        'countries' => [
            'label' => 'Countries', 'singular' => 'Country',
            'name' => 'country_name', 'extra' => ['country_code' => 'Code'],
            'parent' => null, 'child' => null,
        ],
        'districts' => [
            'label' => 'Districts', 'singular' => 'District',
            'name' => 'name', 'extra' => [],
            'parent' => null, 'child' => 'counties',
        ],
        'counties' => [
            'label' => 'Counties', 'singular' => 'County',
            'name' => 'county_name', 'extra' => [],
            'parent' => ['type' => 'districts', 'column' => 'district_id'], 'child' => 'sub_counties',
        ],
        'sub_counties' => [
            'label' => 'Sub-counties', 'singular' => 'Sub-county',
            'name' => 'sub_county_name', 'extra' => [],
            'parent' => ['type' => 'counties', 'column' => 'county_id'], 'child' => 'parishes',
        ],
        'parishes' => [
            'label' => 'Parishes', 'singular' => 'Parish',
            'name' => 'parish_name', 'extra' => [],
            'parent' => ['type' => 'sub_counties', 'column' => 'sub_county_id'], 'child' => 'villages',
        ],
        'villages' => [
            'label' => 'Villages', 'singular' => 'Village',
            'name' => 'village_name', 'extra' => [],
            'parent' => ['type' => 'parishes', 'column' => 'parish_id'], 'child' => null,
        ],
    ];

    /** Columns returned by the APIs. */
    private const PUBLIC_COLUMNS = ['id', 'created_at', 'updated_at'];

    public function config(string $type): array
    {
        abort_unless(isset(self::TYPES[$type]), 404);

        return self::TYPES[$type];
    }

    /** One page of rows, ordered by name, optionally searched and limited to one parent. */
    public function paginate(string $type, ?string $search = null, ?int $parent = null, int $perPage = 50): LengthAwarePaginator
    {
        $config = $this->config($type);
        $query = $this->db()->table($type)->orderBy($config['name']);

        if ($search !== null && $search !== '') {
            $query->where($config['name'], 'like', '%'.addcslashes($search, '%_\\').'%');
        }
        if ($config['parent'] && $parent) {
            $query->where($config['parent']['column'], $parent);
        }

        return $query->paginate(max(1, min(500, $perPage)));
    }

    public function find(string $type, int $id): ?object
    {
        $this->config($type);

        return $this->db()->table($type)->where('id', $id)->first();
    }

    public function findOrFail(string $type, int $id): object
    {
        return $this->find($type, $id) ?? abort(404);
    }

    /**
     * Validates $input for a new (or, with $ignoreId, an existing) row.
     *
     * @throws ValidationException
     */
    public function validate(string $type, array $input, ?int $ignoreId = null): array
    {
        $config = $this->config($type);
        $unique = Rule::unique('central.'.$type, $config['name'])->ignore($ignoreId);

        $rules = [$config['name'] => ['required', 'string', 'max:190']];

        if ($config['parent']) {
            $parentColumn = $config['parent']['column'];
            $rules[$parentColumn] = ['required', 'integer', Rule::exists('central.'.$config['parent']['type'], 'id')];
            // The same name may exist under different parents (e.g. two "Central" counties).
            $unique->where($parentColumn, $input[$parentColumn] ?? null);
        }

        $rules[$config['name']][] = $unique;

        foreach (array_keys($config['extra']) as $column) {
            $rules[$column] = ['required', 'string', 'max:20'];
        }

        return Validator::make($input, $rules)->validate();
    }

    public function create(string $type, array $data, ?int $userId): object
    {
        $this->config($type);
        $id = $this->db()->table($type)->insertGetId($data + [
            'created_by' => $userId,
            'updated_by' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->findOrFail($type, $id);
    }

    public function update(string $type, int $id, array $data, ?int $userId): object
    {
        $this->findOrFail($type, $id);
        $this->db()->table($type)->where('id', $id)->update($data + [
            'updated_by' => $userId,
            'updated_at' => now(),
        ]);

        return $this->findOrFail($type, $id);
    }

    /**
     * Deletes a row that has no children.
     *
     * @throws ValidationException when it still has children
     */
    public function delete(string $type, int $id): object
    {
        $config = $this->config($type);
        $row = $this->findOrFail($type, $id);

        if ($config['child']) {
            $childColumn = self::TYPES[$config['child']]['parent']['column'];

            if ($this->db()->table($config['child'])->where($childColumn, $id)->exists()) {
                throw ValidationException::withMessages([
                    'delete' => "This {$config['singular']} still has ".strtolower(self::TYPES[$config['child']]['label']).'. Delete or move them first.',
                ]);
            }
        }

        $this->db()->table($type)->where('id', $id)->delete();

        return $row;
    }

    /** A row as the APIs return it: id, name, parent id, extra columns, timestamps. */
    public function present(string $type, object $row): array
    {
        $config = $this->config($type);
        $out = ['id' => (int) $row->id, 'name' => $row->{$config['name']}];

        if ($config['parent']) {
            $column = $config['parent']['column'];
            $out[$column] = $row->{$column} !== null ? (int) $row->{$column} : null;
        }
        foreach (array_keys($config['extra']) as $column) {
            $out[$column] = $row->{$column} ?? null;
        }
        foreach (array_diff(self::PUBLIC_COLUMNS, ['id']) as $column) {
            $out[$column] = isset($row->{$column}) ? Carbon::parse($row->{$column})->toIso8601String() : null;
        }

        return $out;
    }

    /** Field name => rules description, for API documentation. */
    public function fields(string $type): array
    {
        $config = $this->config($type);
        $fields = [$config['name'] => 'required, string, max:190, unique'.($config['parent'] ? ' within the parent' : '')];
        if ($config['parent']) {
            $fields[$config['parent']['column']] = 'required, id of a row in '.$config['parent']['type'];
        }
        foreach (array_keys($config['extra']) as $column) {
            $fields[$column] = 'required, string, max:20';
        }

        return $fields;
    }

    public function parentOptions(array $config): array
    {
        if (! $config['parent']) {
            return [];
        }

        $parent = self::TYPES[$config['parent']['type']];

        return $this->db()->table($config['parent']['type'])
            ->orderBy($parent['name'])
            ->pluck($parent['name'], 'id')
            ->all();
    }

    public function parentNames(array $config, $rows): array
    {
        if (! $config['parent']) {
            return [];
        }

        $parent = self::TYPES[$config['parent']['type']];
        $ids = collect($rows)->pluck($config['parent']['column'])->filter()->unique()->all();

        return $this->db()->table($config['parent']['type'])
            ->whereIn('id', $ids)
            ->pluck($parent['name'], 'id')
            ->all();
    }

    private function db(): ConnectionInterface
    {
        return DB::connection('central');
    }
}
