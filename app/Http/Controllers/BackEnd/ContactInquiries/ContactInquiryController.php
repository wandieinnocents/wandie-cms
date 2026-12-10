<?php

namespace App\Http\Controllers\BackEnd\ContactInquiries;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactInquiryController extends Controller
{
    use ManagesCmsRecords;

    protected string $modelClass = ContactInquiry::class;
    protected string $viewPath = 'backend.pages_backend.contact_inquiries';
    protected string $routeBase = 'cms.contact_inquiries';
    protected string $label = 'Contact Inquiry';
    protected array $uploadFields = [];

    public function __construct()
    {
        $this->middleware('module.active:contact_inquiries');
        $this->middleware('permission:contact-inquiry-list', ['only' => ['index']]);
        $this->middleware('permission:contact-inquiry-show', ['only' => ['show']]);
        $this->middleware('permission:contact-inquiry-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:contact-inquiry-delete', ['only' => ['destroy']]);
        $this->middleware('permission:contact-inquiry-restore|contact-inquiry-force-delete', ['only' => ['trash']]);
        $this->middleware('permission:contact-inquiry-restore', ['only' => ['restore']]);
        $this->middleware('permission:contact-inquiry-force-delete', ['only' => ['forceDelete']]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $records = ContactInquiry::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    foreach (['name', 'email', 'subject', 'message'] as $column) {
                        $inner->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.pages_backend.contact_inquiries.index', compact('records', 'search'));
    }

    public function show($id)
    {
        $record = ContactInquiry::query()->findOrFail($id);
        if ($record->status === 'new') {
            $record->status = 'read';
            $record->save();
        }

        return view('backend.pages_backend.contact_inquiries.show', get_defined_vars());
    }

    public function edit($id)
    {
        $record = ContactInquiry::findOrFail($id);

        return view('backend.pages_backend.contact_inquiries.edit', [
            'record' => $record,
        ]);
    }

    public function update(Request $request, $id)
    {
        $record = ContactInquiry::findOrFail($id);

        $data = $request->validate([
            'status' => ['required', 'in:new,read,replied,closed'],
            'internal_notes' => ['nullable', 'string', 'max:10000'],
        ]);

        if (($data['status'] ?? null) === 'replied' && ! $record->replied_at) {
            $data['replied_at'] = now();
        }

        $record->fill($data);
        $record->updated_by = Auth::id();
        $record->save();

        return redirect()->route('cms.contact_inquiries.index')->with('messageupdate', 'Contact Inquiry updated successfully.');
    }

    public function destroy($id)
    {
        $record = ContactInquiry::findOrFail($id);

        $record->updated_by = Auth::id();
        $record->save();
        $record->delete();

        return redirect()->route('cms.contact_inquiries.index')->with('messagedelete', 'Contact Inquiry moved to trash.');
    }
}
