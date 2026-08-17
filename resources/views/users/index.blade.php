@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- =========================================================
         ADD USER BUTTON
    ========================================================== --}}
    <div class="d-flex justify-content-end mb-4">

        <button type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#addUserModal">

            Add User

        </button>

    </div>


    {{-- =========================================================
         SUCCESS MESSAGE
    ========================================================== --}}
    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    {{-- =========================================================
         GENERAL ERROR MESSAGE
    ========================================================== --}}
    @if(session('error'))

        <div class="alert alert-danger">
            {{ session('error') }}
        </div>

    @endif


    {{-- =========================================================
         VALIDATION ERRORS
    ========================================================== --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- =========================================================
         USER LIST CARD
    ========================================================== --}}
    <div class="card">

        {{-- Card Header --}}
        <div class="card-header">

            <h5 class="card-title">
                User List
            </h5>

        </div>


        {{-- Card Body --}}
        <div class="card-body">

            <div class="table-responsive">

                <table class="table modern-table align-middle">

                    {{-- =================================================
                         TABLE HEADER
                    ================================================== --}}
                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Full Name</th>

                            <th>Username</th>

                            <th>Role</th>

                            <th>Email</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    {{-- =================================================
                         TABLE BODY
                    ================================================== --}}
                    <tbody>

                        @forelse($users as $user)

                            <tr>

                                {{-- ID --}}
                                <td>
                                    {{ $user->id }}
                                </td>


                                {{-- Full Name --}}
                                <td>
                                    {{ $user->name }}
                                </td>


                                {{-- Username --}}
                                <td>
                                    {{ $user->username }}
                                </td>


                                {{-- Role --}}
                                <td>

                                    @forelse($user->roles as $role)

                                        <span class="badge bg-primary">
                                            {{ $role->name }}
                                        </span>

                                    @empty

                                        <span class="text-muted">
                                            No Role
                                        </span>

                                    @endforelse

                                </td>


                                {{-- Email --}}
                                <td>
                                    {{ $user->email }}
                                </td>


                                {{-- =================================================
                                     ACTION BUTTONS
                                ================================================== --}}
                                <td>

                                    <div class="d-flex gap-2">

                                        {{-- Edit --}}
                                        <a href="{{ route('users.edit', $user->id) }}"
                                           class="btn btn-sm btn-primary">

                                            Edit

                                        </a>


                                        {{-- Password --}}
                                        {{-- Enable this when password route is ready --}}

                                        {{--
                                        <a href="{{ route('users.password.edit', $user->id) }}"
                                           class="btn btn-sm btn-warning">

                                            Password

                                        </a>
                                        --}}


                                        {{-- Delete --}}
                                        <form action="{{ route('users.destroy', $user->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this user?');">

                                            @csrf

                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">

                                                Delete

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            {{-- No Users --}}
                            <tr>

                                <td colspan="6"
                                    class="text-center text-muted py-4">

                                    No users found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- =========================================================
         ADD USER MODAL
    ========================================================== --}}
    <div class="modal fade"
         id="addUserModal"
         tabindex="-1"
         aria-labelledby="addUserModalLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content">


                {{-- =================================================
                     MODAL HEADER
                ================================================== --}}
                <div class="modal-header">

                    <h5 class="modal-title"
                        id="addUserModalLabel">

                        Add User

                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                    </button>

                </div>


                {{-- =================================================
                     ADD USER FORM
                ================================================== --}}
                <form action="{{ route('users.store') }}"
                      method="POST">

                    @csrf


                    {{-- =================================================
                         MODAL BODY
                    ================================================== --}}
                    <div class="modal-body">

                        <div class="row g-3">


                            {{-- Full Name --}}
                            <div class="col-md-6">

                                <label for="name"
                                       class="form-label">

                                    Full Name

                                </label>

                                <input type="text"
                                       name="name"
                                       id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}"
                                       placeholder="Enter full name"
                                       required>

                                @error('name')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- Username --}}
                            <div class="col-md-6">

                                <label for="username"
                                       class="form-label">

                                    Username

                                </label>

                                <input type="text"
                                       name="username"
                                       id="username"
                                       class="form-control @error('username') is-invalid @enderror"
                                       value="{{ old('username') }}"
                                       placeholder="Enter username"
                                       required>

                                @error('username')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- Email --}}
                            <div class="col-md-6">

                                <label for="email"
                                       class="form-label">

                                    Email

                                </label>

                                <input type="email"
                                       name="email"
                                       id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}"
                                       placeholder="Enter email"
                                       required>

                                @error('email')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- Password --}}
                            <div class="col-md-6">

                                <label for="password"
                                       class="form-label">

                                    Password

                                </label>

                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Enter password"
                                       required>

                                @error('password')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- Department --}}
                            <div class="col-md-6">

                                <label for="department_id"
                                       class="form-label">

                                    Department

                                </label>

                                <select name="department_id"
                                        id="department_id"
                                        class="form-select @error('department_id') is-invalid @enderror"
                                        required>

                                    <option value="">
                                        Select Department
                                    </option>

                                    @foreach($departments as $department)

                                        <option value="{{ $department->id }}"
                                            {{ old('department_id') == $department->id ? 'selected' : '' }}>

                                            {{ $department->name }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('department_id')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- Role --}}
                            <div class="col-md-6">

                                <label for="role"
                                       class="form-label">

                                    Role

                                </label>

                                <select name="role"
                                        id="role"
                                        class="form-select @error('role') is-invalid @enderror"
                                        required>

                                    <option value="">
                                        Select Role
                                    </option>

                                    @foreach($roles as $role)

                                        <option value="{{ $role->name }}"
                                            {{ old('role') == $role->name ? 'selected' : '' }}>

                                            {{ $role->name }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('role')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- Status --}}
                            <div class="col-md-6">

                                <label for="status"
                                       class="form-label">

                                    Status

                                </label>

                                <select name="status"
                                        id="status"
                                        class="form-select @error('status') is-invalid @enderror"
                                        required>

                                    <option value="1"
                                        {{ old('status', '1') == '1' ? 'selected' : '' }}>

                                        Active

                                    </option>

                                    <option value="0"
                                        {{ old('status') === '0' ? 'selected' : '' }}>

                                        Inactive

                                    </option>

                                </select>

                                @error('status')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         MODAL FOOTER
                    ================================================== --}}
                    <div class="modal-footer">

                        <button type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">

                            Cancel

                        </button>


                        <button type="submit"
                                class="btn btn-primary">

                            Save User

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>


{{-- =============================================================
     REOPEN ADD USER MODAL WHEN VALIDATION FAILS
============================================================= --}}
@if($errors->any())

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const modalElement =
                document.getElementById('addUserModal');

            if (modalElement) {

                const addUserModal =
                    new bootstrap.Modal(modalElement);

                addUserModal.show();

            }

        });
    </script>

@endif

@endsection
