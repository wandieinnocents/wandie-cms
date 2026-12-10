<?php

namespace App\Http\Controllers\BackEnd\Projects;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\ProjectCategory;
use App\Services\Users\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProjectCategoryController extends Controller
{
    use RequiresPermissions;

    public function __construct(protected UserService $userService)
    {
        $this->requirePermissions([
            'project-category-list' => ['index'],
            'project-category-create' => ['create', 'store'],
            'project-category-show' => ['show'],
            'project-category-edit' => ['edit', 'update'],
            'project-category-delete' => ['destroy'],
        ]);

    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $project_categories = ProjectCategory::orderBy('id', 'desc')->get();
        $users = $this->userService->pluckUserFullName();

        return view('backend.pages_backend.project_categories.index', compact('project_categories', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.pages_backend.project_categories.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:project_categories,name',
        ]);

        $project_category = new ProjectCategory;
        $project_category->name = $request->name;
        $project_category->status = $request->status;
        $project_category->created_by = auth()->user()->id;
        // $project_category->updated_by = auth()->user()->id;
        $project_category->save();

        return redirect()->route('project_categories.index')->with('messagesave', 'Project category created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $project_category = ProjectCategory::find($id);

        return view('backend.pages_backend.project_categories.edit', compact('project_category'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|unique:project_categories,name,'.$id,
        ]);

        $project_category = ProjectCategory::find($id);
        $project_category->name = $request->name;
        $project_category->status = $request->status;
        $project_category->created_by = $request->created_by;
        $project_category->updated_by = auth()->id();
        $project_category->save();

        return redirect()->route('project_categories.index')->with('messageupdate', 'Project category updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $project_category = ProjectCategory::find($id);
        $project_category->delete();

        return redirect()->route('project_categories.index')->with('messagedelete', 'Project category deleted successfully');
    }
}
