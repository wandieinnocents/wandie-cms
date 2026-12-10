<?php

namespace App\Http\Controllers\BackEnd\Projects;

use App\Http\Controllers\Controller;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StatusController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:project-status-manage');
    }

    public function index()
    {
        $statuses = Status::orderBy('type')->orderBy('sort_order')->get();
        return view('backend.pages_backend.statuses.index', compact('statuses'));
    }

    public function create()
    {
        return view('backend.pages_backend.statuses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:project,task',
            'name' => 'required|string',
            'color' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_default' => 'nullable|boolean',
            'is_terminal' => 'nullable|boolean',
        ]);

        $slug = Str::slug($request->name);

        if (Status::where('type', $request->type)->where('slug', $slug)->exists()) {
            return back()->withErrors(['name' => 'A status with this name already exists for this type.'])->withInput();
        }

        if ($request->boolean('is_default')) {
            Status::where('type', $request->type)->update(['is_default' => false]);
        }

        $status = new Status();
        $status->type = $request->type;
        $status->name = $request->name;
        $status->slug = $slug;
        $status->color = $request->color;
        $status->sort_order = $request->sort_order ?? 0;
        $status->is_default = $request->boolean('is_default');
        $status->is_terminal = $request->boolean('is_terminal');
        $status->created_by = auth()->id();
        $status->save();

        return redirect()->route('statuses.index')->with('messagesave', 'Status created successfully');
    }

    public function edit($id)
    {
        $status = Status::findOrFail($id);
        return view('backend.pages_backend.statuses.edit', compact('status'));
    }

    public function update(Request $request, $id)
    {
        $status = Status::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'color' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_default' => 'nullable|boolean',
            'is_terminal' => 'nullable|boolean',
        ]);

        if ($request->boolean('is_default')) {
            Status::where('type', $status->type)->where('id', '!=', $status->id)->update(['is_default' => false]);
        }

        $status->name = $request->name;
        $status->color = $request->color;
        $status->sort_order = $request->sort_order ?? 0;
        $status->is_default = $request->boolean('is_default');
        $status->is_terminal = $request->boolean('is_terminal');
        $status->updated_by = auth()->id();
        $status->save();

        return redirect()->route('statuses.index')->with('messageupdate', 'Status updated successfully');
    }

    public function destroy($id)
    {
        $status = Status::findOrFail($id);

        $inUse = $status->type === 'project'
            ? \App\Models\Project::where('status_id', $status->id)->exists()
            : \App\Models\ProjectTask::where('status_id', $status->id)->exists();

        if ($inUse) {
            return back()->with('messagedelete_error', 'This status is in use and cannot be deleted.');
        }

        $status->delete();

        return redirect()->route('statuses.index')->with('messagedelete', 'Status deleted successfully');
    }
}
