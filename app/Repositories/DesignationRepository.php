<?php

namespace App\Repositories;

use App\Models\Designation;

class DesignationRepository
{
    public function getAll()
    {
        return Designation::query()->with('department')->orderBy('id' , 'asc')->get();
    }

    public function findById(int $id)
    {
        return Designation::with('department')->findOrFail($id);

    }

    public function create(array $data)

    {
        return Designation::create ($data);
    }

    public function update(int $id, array $data)
    {
        $designation = Designation::findOrFail($id);

        $designation->update($data);

        return $designation;
    }

    public function delete(int $id)
    {
        $designation = Designation::findOrFail($id);

        return $designation->delete();
    }
}
