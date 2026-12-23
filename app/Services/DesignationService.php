<?php

namespace App\Services;

use App\Repositories\DesignationRepository;

class DesignationService
{
    public function __construct(
        protected DesignationRepository $designationRepository
    ) {
    }

    public function getAllDesignations()
    {
        return $this->designationRepository->getAll();
    }

    public function createDesignation(array $data)
    {
        return $this->designationRepository->create($data);
    }

    public function getDesignationById(int $id)
    {
        return $this->designationRepository->findById($id);
    }

    public function updateDesignation(int $id, array $data)
    {
        return $this->designationRepository->update($id, $data);
    }

    public function deleteDesignation(int $id)
    {
        return $this->designationRepository->delete($id);
    }
}
