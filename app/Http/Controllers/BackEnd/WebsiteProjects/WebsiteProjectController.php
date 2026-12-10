<?php

namespace App\Http\Controllers\BackEnd\WebsiteProjects;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\WebsiteProject;
use App\Models\WebsiteProjectActivity;
use App\Models\WebsiteProjectCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WebsiteProjectController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = WebsiteProject::class;
    protected string $viewPath = 'backend.pages_backend.website_projects';
    protected string $routeBase = 'cms.projects';
    protected string $label = 'Project';
    protected array $uploadFields = ['image'];

    public function __construct()
    {
        $this->middleware('module.active:projects');
        $this->middleware('permission:website-project-list', ['only' => ['index']]);
        $this->middleware('permission:website-project-show', ['only' => ['show']]);
        $this->middleware('permission:website-project-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:website-project-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:website-project-delete', ['only' => ['destroy']]);
        $this->middleware('permission:website-project-restore|website-project-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:website-project-restore', ['only' => ['restore']]);
        $this->middleware('permission:website-project-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = WebsiteProject::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['title', 'location', 'summary'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.website_projects.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.website_projects.create', [
            'record' => null,
            'projectCategories' => $this->categoryOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $id = null;
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title')))]);
        $this->dropBlankActivities($request);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:website_projects,slug'],
            'website_project_category_id' => ['required', 'integer', 'exists:website_project_categories,id,deleted_at,NULL'],
            'summary' => ['nullable', 'string', 'max:10000'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'gallery' => ['nullable', 'array', 'max:30'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'activities' => ['nullable', 'array', 'max:100'],
            'activities.*.id' => ['nullable', 'integer'],
            'activities.*.title' => ['required', 'string', 'max:255'],
            'activities.*.description' => ['nullable', 'string', 'max:5000'],
            'activities.*.activity_date' => ['nullable', 'date'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'icon' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'progress' => ['required', 'in:planned,ongoing,completed'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [], $this->fieldNames());

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/projects', []);

        $activities = $data['activities'] ?? [];
        unset($data['gallery'], $data['activities']);

        $this->saveWithGallery($request, function () use ($data, $activities) {
            $record = new WebsiteProject();
            $record->fill($data);
            $record->created_by = Auth::id();
            $record->updated_by = Auth::id();
            $record->save();
            $this->syncActivities($record, $activities);

            return $record;
        });

        return redirect()->route('cms.projects.index')->with('messagesave', 'Project created successfully.');
    }

    public function show($id)
    {
        $record = WebsiteProject::query()->findOrFail($id);
        $record->load(['images', 'activities', 'category']);

        return view('backend.pages_backend.website_projects.show', compact('record'));
    }

    public function edit($id)
    {
        $record = WebsiteProject::findOrFail($id);
        $record->load(['images', 'activities']);

        return view('backend.pages_backend.website_projects.edit', [
            'record' => $record,
            'projectCategories' => $this->categoryOptions($record->website_project_category_id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = WebsiteProject::findOrFail($id);
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title')))]);
        $this->dropBlankActivities($request);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:website_projects,slug,'.$id],
            'remove_gallery' => ['nullable', 'array'],
            'remove_gallery.*' => ['integer'],
            'website_project_category_id' => ['required', 'integer', 'exists:website_project_categories,id,deleted_at,NULL'],
            'summary' => ['nullable', 'string', 'max:10000'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'gallery' => ['nullable', 'array', 'max:30'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'activities' => ['nullable', 'array', 'max:100'],
            'activities.*.id' => ['nullable', 'integer'],
            'activities.*.title' => ['required', 'string', 'max:255'],
            'activities.*.description' => ['nullable', 'string', 'max:5000'],
            'activities.*.activity_date' => ['nullable', 'date'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'icon' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'progress' => ['required', 'in:planned,ongoing,completed'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [], $this->fieldNames());

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/projects', $record->getAttributes());

        $activities = $data['activities'] ?? [];
        unset($data['gallery'], $data['remove_gallery'], $data['activities']);

        // Only images belonging to this project can be removed.
        $removed = $record->images()->whereIn('id', $request->input('remove_gallery', []))->get();

        $this->saveWithGallery($request, function () use ($record, $data, $removed, $activities) {
            $record->fill($data);
            $record->updated_by = Auth::id();
            $record->save();
            $record->images()->whereIn('id', $removed->modelKeys())->delete();
            $this->syncActivities($record, $activities);

            return $record;
        });

        foreach ($removed as $image) {
            delete_public_upload($image->file);
        }

        return redirect()->route('cms.projects.index')->with('messageupdate', 'Project updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'title', ['is_active' => false, 'is_featured' => false], 'Project duplicated. It stays inactive until you turn it on.', function ($source, $copy) {
            $copied = [];

            try {
                foreach ($source->images as $image) {
                    $file = copy_public_upload($image->file, 'website/projects/gallery');

                    if ($file) {
                        $copied[] = $file;
                        $copy->images()->create(['file' => $file, 'sort_order' => $image->sort_order, 'created_by' => Auth::id()]);
                    }
                }

                foreach ($source->activities as $activity) {
                    $newActivity = $activity->replicate();
                    $newActivity->website_project_id = $copy->id;
                    $newActivity->created_by = Auth::id();
                    $newActivity->updated_by = Auth::id();
                    $newActivity->save();
                }
            } catch (\Throwable $e) {
                array_map('delete_public_upload', $copied);

                throw $e;
            }
        });
    }

    public function destroy($id)
    {
        $record = WebsiteProject::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.projects.index')->with('messagedelete', 'Project moved to trash.');
    }

    /** Active categories, plus the project's current one even if it was turned off. */
    private function categoryOptions(?int $currentId = null)
    {
        return WebsiteProjectCategory::query()
            ->where(fn ($query) => $query->where('is_active', true)->when($currentId, fn ($q) => $q->orWhere('id', $currentId)))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /** Readable names for validation messages about rows and multiple uploads. */
    private function fieldNames(): array
    {
        return [
            'activities.*.title' => 'activity name',
            'activities.*.description' => 'activity description',
            'activities.*.activity_date' => 'activity date',
            'gallery.*' => 'gallery image',
            'website_project_category_id' => 'category',
        ];
    }

    /** A row with nothing typed in it is treated as if it was never added. */
    private function dropBlankActivities(Request $request): void
    {
        $rows = array_filter((array) $request->input('activities', []), function ($row) {
            return is_array($row) && (filled($row['title'] ?? null) || filled($row['description'] ?? null) || filled($row['activity_date'] ?? null));
        });

        $request->merge(['activities' => array_values($rows)]);
    }

    /**
     * Makes the project's activities match the submitted rows: rows that already
     * exist are updated, new ones are added, and any left out are removed. An id
     * that does not belong to this project is treated as a new row.
     */
    private function syncActivities(WebsiteProject $record, array $rows): void
    {
        $existing = $record->activities()->get()->keyBy('id');
        $kept = [];

        foreach (array_values($rows) as $position => $row) {
            $activity = $existing->get((int) ($row['id'] ?? 0));

            if (! $activity) {
                $activity = new WebsiteProjectActivity(['website_project_id' => $record->id]);
                $activity->created_by = Auth::id();
            }

            $activity->fill([
                'title' => $row['title'],
                'description' => $row['description'] ?? null,
                'activity_date' => $row['activity_date'] ?? null,
                'sort_order' => $position + 1,
            ]);
            $activity->updated_by = Auth::id();
            $activity->save();

            $kept[] = $activity->id;
        }

        $record->activities()->whereNotIn('id', $kept)->delete();
    }

    /**
     * Saves the project and any newly uploaded gallery images together. If that
     * fails, the image files already moved into place are removed again.
     */
    private function saveWithGallery(Request $request, callable $saveProject): WebsiteProject
    {
        $folder = 'website/projects/gallery';
        $moved = [];

        try {
            return DB::transaction(function () use ($request, $saveProject, $folder, &$moved) {
                $record = $saveProject();
                $next = (int) $record->images()->max('sort_order');

                foreach ($request->file('gallery', []) as $file) {
                    $name = Str::random(32).'.'.$file->extension();
                    $file->move(public_path(public_upload_path($folder)), $name);
                    $moved[] = public_upload_url($folder, $name);

                    $record->images()->create([
                        'file' => end($moved),
                        'sort_order' => ++$next,
                        'created_by' => Auth::id(),
                    ]);
                }

                return $record;
            });
        } catch (\Throwable $e) {
            array_map('delete_public_upload', $moved);

            throw $e;
        }
    }
}
