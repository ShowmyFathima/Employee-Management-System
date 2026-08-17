<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {
    }

    /**
     * Display the list of users.
     */
    public function index(): View
    {
        // Get all users
        $users = $this->userService->getAllUsers();

        // Get departments and roles
        // required for Add User modal
        $createData = $this->userService->getCreateData();

        return view(
            'users.index',
            array_merge(
                ['users' => $users],
                $createData
            )
        );
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        $createData = $this->userService->getCreateData();

        return view(
            'users.create',
            $createData
        );
    }

    /**
     * Store a newly created user.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->userService->createUser(
            $request->validated()
        );

        return redirect()
            ->route('users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Show the form for editing a user.
     */
    public function edit(int $id): View
    {
        $user = $this->userService->getUserById($id);

        $createData = $this->userService->getCreateData();

        return view(
            'users.edit',
            array_merge(
                ['user' => $user],
                $createData
            )
        );
    }

    /**
     * Update the specified user.
     */
    public function update(
        StoreUserRequest $request,
        int $id
    ): RedirectResponse {
        $this->userService->updateUser(
            $id,
            $request->validated()
        );

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user.
     */
    public function destroy(int $id): RedirectResponse
    {
        $this->userService->deleteUser($id);

        return redirect()
            ->route('users.index')
            ->with('success', 'User deleted successfully.');
    }
}
