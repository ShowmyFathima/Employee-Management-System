<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\DepartmentRequest;
use App\Services\DepartmentService;

class DepartmentController extends Controller
{
    /**
     * Service Object
     */
    protected DepartmentService $departmentService;

    /**
     * Constructor
     */
    public function __construct(DepartmentService $departmentService)
    {
        $this->departmentService = $departmentService;
    }

    /**
     * Display Department List
     */
    public function index()
    {
        $departments = $this->departmentService->getAllDepartments();

        return view('departments.index', compact('departments'));
    }

    /**
     * Show Create Form
     */
    public function create()
    {
        return view('departments.create');
    }

    /**
     * Store Department
     */
    public function store(DepartmentRequest $request)
    {
         $data = $request->validated();

    $data['created_by'] = Auth::id();

    $this->departmentService->createDepartment($data);

    return redirect()
        ->route('departments.index')
        ->with('success', 'Department Created Successfully');
    }

    /**
     * Display Single Department
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show Edit Form
     */
    public function edit(int $id)
    {
        $department = $this->departmentService->getDepartmentById($id);

        return view('departments.edit', compact('department'));
    }

    /**
     * Update Department
     */
    public function update(DepartmentRequest $request, int $id)
    {
        $this->departmentService->updateDepartment(
            $id,
            $request->validated()
        );

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department Updated Successfully');
    }

    /**
     * Delete Department
     */
    public function destroy(int $id)
    {
        $this->departmentService->deleteDepartment($id);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department Deleted Successfully');
    }
}
