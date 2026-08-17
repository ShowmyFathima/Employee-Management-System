<?php

namespace App\Services;

use App\Repositories\DepartmentRepository;

class DepartmentService
{
    protected DepartmentRepository $departmentRepository;

    public function __construct(DepartmentRepository $departmentRepository)
    {
        $this->departmentRepository = $departmentRepository;
    }

    public function getAllDepartments()
    {
        return $this->departmentRepository->getAll();
    }

    public function createDepartment(array $data)
    {
        return $this->departmentRepository->create($data);
    }

    public function getDepartmentById(int $id)
    {
        return $this->departmentRepository->findById($id);
    }

    public function updateDepartment(int $id, array $data)
    {
        return $this->departmentRepository->update($id, $data);
    }

    public function deleteDepartment(int $id)
    {
        return $this->departmentRepository->delete($id);
    }
}
