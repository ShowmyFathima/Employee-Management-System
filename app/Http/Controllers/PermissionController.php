<?php

namespace App\Http\Controllers;
use App\Services\PermissionService;
use Illuminate\View\View;
use Illuminate\Http\Request;



class PermissionController extends Controller
{
        protected  PermissionService $permissionService;

    public function __construct(PermissionService $permissionService)
    {
        $this->permissionService = $permissionService;
    }

    /**
     * Display the permission management page.
     */
    public function index(): View
    {
        $permissions = $this->permissionService->getAllPermissions();
        $roles= $this->permissionService->getAllRoles();

        return view('permissions.index', compact('roles'));
    }

        /**
     * Display the permission assignment page.
     */
    public function create(): View
    {
        $permissions = $this->permissionService->getAllPermissions();
        $roles = $this->permissionService->getAllRoles();

        return view(
            'permissions.create',
            compact('permissions', 'roles')
        );
    }

    public function update(Request $request)
{
    $request->validate([
        'role_id' => 'required|exists:roles,id',
        'permissions' => 'nullable|array',
        'permissions.*' => 'exists:permissions,name',
    ]);

    $this->permissionService->assignPermissions(
        $request->role_id,
        $request->permissions ?? []
    );

    return redirect()
        ->route('permissions.index')
        ->with('success', 'Permissions Updated Successfully');
}
public function edit(int $roleId): View
{
    $role = $this->permissionService->getRoleById($roleId);

    $permissions = $this->permissionService->getAllPermissions();

   $assignedPermissions = $role->permissions->pluck('name')->toArray();

   return view('permissions.edit',compact('role','permissions','assignedPermissions'));
}

   // Delete Role  Assignment
    public function destroy(int $Id)
    {
        $this->permissionService->deleteRole($Id);

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Role Deleted Successfully');
    }

}
