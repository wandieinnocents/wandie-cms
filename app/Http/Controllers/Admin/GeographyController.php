<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Platform\GeographyService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Platform console: shared geography reference data (central database).
 *
 * One controller serves every level (GeographyService::TYPES):
 * countries | districts > counties > sub_counties > parishes > villages.
 * Tenants read these tables through models using CentralConnection.
 */
class GeographyController extends Controller
{
    public const TYPES = GeographyService::TYPES;

    public function __construct(private GeographyService $geography) {}

    public function index(Request $request, string $type)
    {
        $config = $this->geography->config($type);

        $parent = $config['parent'] && $request->filled('parent') ? $request->integer('parent') : null;
        $rows = $this->geography->paginate($type, (string) $request->string('q'), $parent)->withQueryString();

        return view('platform.geography.index', [
            'type' => $type,
            'config' => $config,
            'types' => self::TYPES,
            'rows' => $rows,
            'parentNames' => $this->geography->parentNames($config, $rows->getCollection()),
            'parentRecord' => $parent ? $this->geography->find($config['parent']['type'], $parent) : null,
        ]);
    }

    public function create(Request $request, string $type)
    {
        $config = $this->geography->config($type);

        return view('platform.geography.form', [
            'type' => $type,
            'config' => $config,
            'types' => self::TYPES,
            'row' => null,
            'parentOptions' => $this->geography->parentOptions($config),
            'selectedParent' => $request->integer('parent') ?: null,
        ]);
    }

    public function store(Request $request, string $type)
    {
        $config = $this->geography->config($type);
        $data = $this->geography->validate($type, $request->all());
        $this->geography->create($type, $data, auth('platform')->id());

        return redirect()
            ->route('platform.geography.index', ['type' => $type] + $this->parentQuery($config, $data))
            ->with('status', "{$config['singular']} added.");
    }

    public function edit(string $type, int $id)
    {
        $config = $this->geography->config($type);

        return view('platform.geography.form', [
            'type' => $type,
            'config' => $config,
            'types' => self::TYPES,
            'row' => $this->geography->findOrFail($type, $id),
            'parentOptions' => $this->geography->parentOptions($config),
            'selectedParent' => null,
        ]);
    }

    public function update(Request $request, string $type, int $id)
    {
        $config = $this->geography->config($type);
        $this->geography->findOrFail($type, $id);
        $data = $this->geography->validate($type, $request->all(), $id);
        $this->geography->update($type, $id, $data, auth('platform')->id());

        return redirect()
            ->route('platform.geography.index', ['type' => $type] + $this->parentQuery($config, $data))
            ->with('status', "{$config['singular']} updated.");
    }

    public function destroy(string $type, int $id)
    {
        $config = $this->geography->config($type);

        try {
            $row = $this->geography->delete($type, $id);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('status', "{$config['singular']} \"{$row->{$config['name']}}\" deleted.");
    }

    private function parentQuery(array $config, array $data): array
    {
        return $config['parent'] ? ['parent' => $data[$config['parent']['column']]] : [];
    }
}
