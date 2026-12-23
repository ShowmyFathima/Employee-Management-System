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


    //      return response()->json([
    //     'message' => 'Department fetched Successfully',
    //     'department' => $departments
    // ], 201);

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

    $department=$this->departmentService->createDepartment($data);

    return redirect()
        ->route('departments.index')
        ->with('success', 'Department Created Successfully');

    // return response()->json([
    //     'message' => 'Department Created Successfully',
    //     'department' => $department
    // ], 201);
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
        // $department = $this->departmentService->getDepartmentById($id);

        // return view('departments.edit', compact('department'));
    }

    /**
     * Update Department
     */
    public function update(DepartmentRequest $request, int $id)
    {
       $department= $this->departmentService->updateDepartment(
            $id,
            $request->validated()
        );

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department Updated Successfully');

    //     return response()->json([
    //     'message' => 'Department updated Successfully',
    //     'department' => $department
    // ], 201);


    }

    /**
     * Delete Department
     */
    public function destroy(int $id)
    {
       $department= $this->departmentService->deleteDepartment($id);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department Deleted Successfully');

    //  return response()->json([
    //     'message' => 'Department delete Successfully',
    //     'department' => $department
    //  ], 201);


    }
}
