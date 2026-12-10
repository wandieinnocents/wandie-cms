<?php

namespace App\Http\Controllers\BackEnd\VolunteerApplications;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\VolunteerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VolunteerApplicationController extends Controller
{
    use ManagesCmsRecords {
        ManagesCmsRecords::forceDelete as protected traitForceDelete;
    }

    protected string $modelClass = VolunteerApplication::class;
    protected string $viewPath = 'backend.pages_backend.volunteer_applications';
    protected string $routeBase = 'cms.volunteer_applications';
    protected string $label = 'Volunteer Application';
    protected array $uploadFields = [];

    public function __construct()
    {
        $this->middleware('module.active:volunteer_applications');
        $this->middleware('permission:volunteer-application-list', ['only' => ['index']]);
        $this->middleware('permission:volunteer-application-show', ['only' => ['show', 'downloadCv']]);
        $this->middleware('permission:volunteer-application-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:volunteer-application-delete', ['only' => ['destroy']]);
        $this->middleware('permission:volunteer-application-restore|volunteer-application-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:volunteer-application-restore', ['only' => ['restore']]);
        $this->middleware('permission:volunteer-application-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = VolunteerApplication::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['full_name', 'email', 'area_of_interest'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.volunteer_applications.index', compact('records', 'search'));
    }

    public function show($id)
    {
        $record = VolunteerApplication::query()->findOrFail($id);

        return view('backend.pages_backend.volunteer_applications.show', compact('record'));
    }

    public function edit($id)
    {
        $record = VolunteerApplication::findOrFail($id);

        return view('backend.pages_backend.volunteer_applications.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = VolunteerApplication::findOrFail($id);

        $data = $request->validate([
            'status' => ['required', 'in:new,reviewing,accepted,declined'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);


        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.volunteer_applications.index')->with('messageupdate', 'Volunteer Application updated successfully.');
    }

    public function destroy($id)
    {
        $record = VolunteerApplication::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.volunteer_applications.index')->with('messagedelete', 'Volunteer Application moved to trash.');
    }

    /** CVs hold personal data, so they stay outside public/ and need the show permission. */
    public function downloadCv($id)
    {
        $record = VolunteerApplication::findOrFail($id);
        abort_unless($record->cv_file && Storage::disk('local')->exists($record->cv_file), 404);

        return Storage::disk('local')->download($record->cv_file, 'cv-'.$record->id.'.'.pathinfo($record->cv_file, PATHINFO_EXTENSION));
    }

    public function forceDelete($id)
    {
        $record = VolunteerApplication::onlyTrashed()->findOrFail($id);

        if ($record->cv_file) {
            Storage::disk('local')->delete($record->cv_file);
        }

        $record->forceDelete();

        return redirect()->route('cms.volunteer_applications.trash')->with('messagedelete', 'Volunteer Application permanently deleted.');
    }
}
