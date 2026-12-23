<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDesignationRequest;
use App\Services\DesignationService;
use App\Models\Department;

class DesignationWebController extends Controller
{
    public function __construct(
        protected DesignationService $designationService
    ) {
    }

    public function index()
    {
        $designations = $this->designationService->getAllDesignations();

        $departments = Department::where('status', '=', '1', 'and')->get();

        return view(
            'designations.index',
            compact(
                'designations',
                'departments'
            )
        );
    }

    public function store(StoreDesignationRequest $request)
    {
        $this->designationService->createDesignation(
            $request->validated()
        );

        return redirect()
            ->route('designations.index')
            ->with(
                'success',
                'Designation created successfully.'
            );
    }

    public function update(
        StoreDesignationRequest $request,
        int $id
    ) {
        $this->designationService->updateDesignation(
            $id,
            $request->validated()
        );

        return redirect()
            ->route('designations.index')
            ->with(
                'success',
                'Designation updated successfully.'
            );
    }

    public function destroy( int $id)
    {
        $this->designationService->deleteDesignation($id);

        return redirect()
            ->route('designations.index')
            ->with(
                'success',
                'Designation deleted successfully.'
            );
    }
}
