<?php

namespace App\Http\Controllers\BackEnd\Testimonials;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = Testimonial::class;
    protected string $viewPath = 'backend.pages_backend.testimonials';
    protected string $routeBase = 'cms.testimonials';
    protected string $label = 'Testimonial';
    protected array $uploadFields = ['photo'];

    public function __construct()
    {
        $this->middleware('module.active:testimonials');
        $this->middleware('permission:testimonial-list', ['only' => ['index']]);
        $this->middleware('permission:testimonial-show', ['only' => ['show']]);
        $this->middleware('permission:testimonial-create', ['only' => ['create', 'store', 'duplicate']]);
        $this->middleware('permission:testimonial-edit', ['only' => ['edit', 'update', 'toggle']]);
        $this->middleware('permission:testimonial-delete', ['only' => ['destroy']]);
        $this->middleware('permission:testimonial-restore|testimonial-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:testimonial-restore', ['only' => ['restore']]);
        $this->middleware('permission:testimonial-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = Testimonial::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['author_name', 'organization', 'quote'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->input('status') === 'active'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.testimonials.index', compact('records', 'search'));
    }

    public function create()
    {
        return view('backend.pages_backend.testimonials.create', [
            'record' => null,
        ]);
    }

    public function store(Request $request)
    {
        $id = null;

        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:255'],
            'author_title' => ['nullable', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'quote' => ['required', 'string', 'max:10000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/testimonials', []);

        $record = new Testimonial();
        $record->fill($data);
        $record->created_by = Auth::id();
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.testimonials.index')->with('messagesave', 'Testimonial created successfully.');
    }

    public function show($id)
    {
        $record = Testimonial::query()->findOrFail($id);

        return view('backend.pages_backend.testimonials.show', compact('record'));
    }

    public function edit($id)
    {
        $record = Testimonial::findOrFail($id);

        return view('backend.pages_backend.testimonials.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = Testimonial::findOrFail($id);

        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:255'],
            'author_title' => ['nullable', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'quote' => ['required', 'string', 'max:10000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data = $this->handleUploads($request, $data, $this->uploadFields, 'website/testimonials', $record->getAttributes());

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.testimonials.index')->with('messageupdate', 'Testimonial updated successfully.');
    }

    public function duplicate($id)
    {
        return $this->duplicateRecord($id, 'author_name', [
            'is_active' => false,
            'is_featured' => false,
        ], 'Testimonial duplicated. It stays inactive until you turn it on.');
    }

    public function destroy($id)
    {
        $record = Testimonial::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.testimonials.index')->with('messagedelete', 'Testimonial moved to trash.');
    }
}
