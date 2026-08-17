<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use App\Services\RoleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoleController extends Controller
{
    protected RoleService $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    /**
     * Display a listing of the roles.
     */
    public function index(): View
    {
        $roles = $this->roleService->getAllRoles();

        return view('roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create(): View
    {
        return view('roles.create');
    }

    /**
     * Store a newly created role.
     */
    public function store(RoleRequest $request): RedirectResponse
    {
        $this->roleService->createRole(
            $request->validated()
        );

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role Created Successfully');
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(int $id): View
    {
        $role = $this->roleService->getRoleById($id);

        return view('roles.edit', compact('role'));
    }

    /**
     * Update the specified role.
     */
    public function update(RoleRequest $request, int $id): RedirectResponse
    {
        $this->roleService->updateRole(
            $id,
            $request->validated()
        );

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role Updated Successfully');
    }

    /**
     * Remove the specified role.
     */
    public function destroy(int $id): RedirectResponse
    {
        $this->roleService->deleteRole($id);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role Deleted Successfully');
    }
}
