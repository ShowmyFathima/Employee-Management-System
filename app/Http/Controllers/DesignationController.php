<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDesignationRequest;
use App\Services\DesignationService;
use Illuminate\Http\JsonResponse;

class DesignationController extends Controller
{
    public function __construct(
        protected DesignationService $designationService
    ) {
    }

    /**
     * Display all designations.
     */
    public function index(): JsonResponse
    {
        $designations = $this->designationService->getAllDesignations();

        return response()->json([
            'success' => true,
            'message' => 'Designations retrieved successfully.',
            'data' => $designations,
        ]);
    }

    /**
     * Store a newly created designation.
     */
    public function store(StoreDesignationRequest $request): JsonResponse
    {
        $designation = $this->designationService->createDesignation(
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Designation created successfully.',
            'data' => $designation,
        ], 201);
    }

    /**
     * Display the specified designation.
     */
    public function show(int $id): JsonResponse
    {
        $designation = $this->designationService->getDesignationById($id);

        return response()->json([
            'success' => true,
            'message' => 'Designation retrieved successfully.',
            'data' => $designation,
        ]);
    }

    /**
     * Update the specified designation.
     */
    public function update(
        StoreDesignationRequest $request,
        int $id
    ): JsonResponse {
        $designation = $this->designationService->updateDesignation(
            $id,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Designation updated successfully.',
            'data' => $designation,
        ]);
    }

    /**
     * Remove the specified designation.
     */
    public function destroy(int $id): JsonResponse
    {
        $this->designationService->deleteDesignation($id);

        return response()->json([
            'success' => true,
            'message' => 'Designation deleted successfully.',
        ]);
    }
}
