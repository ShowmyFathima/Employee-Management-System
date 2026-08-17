<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function getAll()
    {
        return User::query()
            ->with(['department', 'roles'])
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function create(array $data)
    {
        return User::create($data);
    }

    public function findById(int $id)
    {
        return User::findOrFail($id);
    }

    public function update(int $id, array $data)
    {
        $user = $this->findById($id);

        $user->update($data);

        return $user;
    }

    public function delete(int $id)
    {
        $user = $this->findById($id);

        return $user->delete();
    }
}
