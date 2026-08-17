<?php

namespace App\Repositories;

use Spatie\Permission\Models\Role;

class RoleRepository
{
    public function getAll()
    {
        return Role::query()->orderBy('id','asc')->get();
    }

    public function create(array $data)
    {
        return Role::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);
    }

    public function findById(int $id)
    {
        return Role::findOrFail($id);
    }

    public function update(int $id, array $data)
    {
        $role = $this->findById($id);

        $role->update([
            'name' => $data['name'],
        ]);

        return $role;
    }

    public function delete(int $id)
    {
       $role =  $this->findById($id);
         return $role->delete();
    }
}
