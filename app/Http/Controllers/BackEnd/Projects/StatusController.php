<?php

namespace App\Http\Controllers\BackEnd\Projects;

use App\Http\Controllers\Controller;
use App\Models\Status;
use App\Services\Admin\Projects\StatusRecordService;
use Illuminate\Http\Request;

/** Saving and deleting go through StatusRecordService (shared with the API). */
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

    public function store(Request $request, StatusRecordService $service)
    {
        $service->store($request, $request->user());

        return redirect()->route('statuses.index')->with('messagesave', 'Status created successfully');
    }

    public function edit($id)
    {
        $status = Status::findOrFail($id);

        return view('backend.pages_backend.statuses.edit', compact('status'));
    }

    public function update(Request $request, $id, StatusRecordService $service)
    {
        $service->change(Status::findOrFail($id), $request, $request->user());

        return redirect()->route('statuses.index')->with('messageupdate', 'Status updated successfully');
    }

    public function destroy(Request $request, $id, StatusRecordService $service)
    {
        $status = Status::findOrFail($id);
        if ($service->inUse($status)) {
            return back()->with('messagedelete_error', 'This status is in use and cannot be deleted.');
        }

        $service->remove($status, $request->user());

        return redirect()->route('statuses.index')->with('messagedelete', 'Status deleted successfully');
    }
}
