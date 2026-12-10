<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Platform console: shared geography reference data (central database).
 *
 * One controller serves every level, driven by self::TYPES:
 * countries | districts > counties > sub_counties > parishes > villages.
 * Tenants read these tables through models using CentralConnection.
 */
class GeographyController extends Controller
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

    public function index(Request $request, string $type)
    {
        $config = $this->config($type);
        $nameColumn = $config['name'];

        $query = $this->db()->table($type)->orderBy($nameColumn);

        if ($request->filled('q')) {
            $query->where($nameColumn, 'like', '%'.$request->string('q').'%');
        }

        $parentRecord = null;
        if ($config['parent'] && $request->filled('parent')) {
            $query->where($config['parent']['column'], $request->integer('parent'));
            $parentRecord = $this->find($config['parent']['type'], $request->integer('parent'));
        }

        $rows = $query->paginate(50)->withQueryString();

        return view('platform.geography.index', [
            'type' => $type,
            'config' => $config,
            'types' => self::TYPES,
            'rows' => $rows,
            'parentNames' => $this->parentNames($config, $rows->getCollection()),
            'parentRecord' => $parentRecord,
        ]);
    }

    public function create(Request $request, string $type)
    {
        $config = $this->config($type);

        return view('platform.geography.form', [
            'type' => $type,
            'config' => $config,
            'types' => self::TYPES,
            'row' => null,
            'parentOptions' => $this->parentOptions($config),
            'selectedParent' => $request->integer('parent') ?: null,
        ]);
    }

    public function store(Request $request, string $type)
    {
        $config = $this->config($type);
        $data = $this->validated($request, $type, $config);
        $userId = auth('platform')->id();

        $this->db()->table($type)->insert($data + [
            'created_by' => $userId,
            'updated_by' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('platform.geography.index', ['type' => $type] + $this->parentQuery($config, $data))
            ->with('status', "{$config['singular']} added.");
    }

    public function edit(string $type, int $id)
    {
        $config = $this->config($type);

        return view('platform.geography.form', [
            'type' => $type,
            'config' => $config,
            'types' => self::TYPES,
            'row' => $this->findOrFail($type, $id),
            'parentOptions' => $this->parentOptions($config),
            'selectedParent' => null,
        ]);
    }

    public function update(Request $request, string $type, int $id)
    {
        $config = $this->config($type);
        $this->findOrFail($type, $id);
        $data = $this->validated($request, $type, $config, $id);

        $this->db()->table($type)->where('id', $id)->update($data + [
            'updated_by' => auth('platform')->id(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('platform.geography.index', ['type' => $type] + $this->parentQuery($config, $data))
            ->with('status', "{$config['singular']} updated.");
    }

    public function destroy(string $type, int $id)
    {
        $config = $this->config($type);
        $row = $this->findOrFail($type, $id);

        if ($config['child']) {
            $childColumn = self::TYPES[$config['child']]['parent']['column'];

            if ($this->db()->table($config['child'])->where($childColumn, $id)->exists()) {
                return back()->withErrors([
                    'delete' => "This {$config['singular']} still has ".strtolower(self::TYPES[$config['child']]['label']).'. Delete or move them first.',
                ]);
            }
        }

        $this->db()->table($type)->where('id', $id)->delete();

        return back()->with('status', "{$config['singular']} \"{$row->{$config['name']}}\" deleted.");
    }

    /* ------------------------------------------------------------------ */

    private function db(): ConnectionInterface
    {
        return DB::connection('central');
    }

    private function config(string $type): array
    {
        abort_unless(isset(self::TYPES[$type]), 404);

        return self::TYPES[$type];
    }

    private function find(string $type, int $id): ?object
    {
        return $this->db()->table($type)->where('id', $id)->first();
    }

    private function findOrFail(string $type, int $id): object
    {
        return $this->find($type, $id) ?? abort(404);
    }

    private function validated(Request $request, string $type, array $config, ?int $ignoreId = null): array
    {
        $unique = Rule::unique('central.'.$type, $config['name'])->ignore($ignoreId);

        $rules = [$config['name'] => ['required', 'string', 'max:190']];

        if ($config['parent']) {
            $parentColumn = $config['parent']['column'];
            $rules[$parentColumn] = ['required', 'integer', Rule::exists('central.'.$config['parent']['type'], 'id')];
            // Same name may exist under different parents (e.g. two "Central" counties).
            $unique->where($parentColumn, $request->input($parentColumn));
        }

        $rules[$config['name']][] = $unique;

        foreach (array_keys($config['extra']) as $column) {
            $rules[$column] = ['required', 'string', 'max:20'];
        }

        return $request->validate($rules);
    }

    private function parentQuery(array $config, array $data): array
    {
        return $config['parent'] ? ['parent' => $data[$config['parent']['column']]] : [];
    }

    private function parentOptions(array $config): array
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

    private function parentNames(array $config, $rows): array
    {
        if (! $config['parent']) {
            return [];
        }

        $parent = self::TYPES[$config['parent']['type']];
        $ids = $rows->pluck($config['parent']['column'])->filter()->unique()->all();

        return $this->db()->table($config['parent']['type'])
            ->whereIn('id', $ids)
            ->pluck($parent['name'], 'id')
            ->all();
    }
}
