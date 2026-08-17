<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Repositories\DepartmentRepository;
use App\Repositories\RoleRepository;

class UserService
{
    public function __construct(
        protected UserRepository $userRepository,
        protected DepartmentRepository $departmentRepository,
        protected RoleRepository $roleRepository
    ) {}

    /**
     * Get all users with department and role information.
     */
    public function getAllUsers()
    {
        return $this->userRepository->getAll();
    }

    /**
     * Get departments and roles for Add User form/modal.
     */
    public function getCreateData()
    {
        return [
            'departments' => $this->departmentRepository->getAll(),
            'roles' => $this->roleRepository->getAll(),
        ];
    }

    /**
     * Create a new user.
     */
    public function createUser(array $data)
    {
        $role = $data['role'];

        unset($data['role']);

        $user = $this->userRepository->create($data);

        $user->assignRole($role);

        return $user;
    }

    /**
     * Get a single user by ID.
     */
    public function getUserById(int $id)
    {
        return $this->userRepository->findById($id);
    }

    /**
     * Update an existing user.
     */
    public function updateUser(int $id, array $data)
    {
        return $this->userRepository->update($id, $data);
    }

    /**
     * Delete a user.
     */
    public function deleteUser(int $id)
    {
        return $this->userRepository->delete($id);
    }
}
