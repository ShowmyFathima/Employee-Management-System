<?php

namespace App\Services;

use App\Repositories\RoleRepository;

class RoleService
{
    protected RoleRepository $roleRepository;

    public function __construct(RoleRepository $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }

    public function getAllRoles()
    {
        return $this->roleRepository->getAll();
    }

    public function createRole(array $data)
    {
        return $this->roleRepository->create($data);
    }

    public function getRoleById(int $id)
    {
        return $this->roleRepository->findById($id);
    }

    public function updateRole(int $id, array $data)
    {
        return $this->roleRepository->update($id, $data);
    }

    public function deleteRole(int $id)
    {
        return $this->roleRepository->delete($id);
    }
}
