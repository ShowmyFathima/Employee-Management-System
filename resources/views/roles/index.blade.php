@extends('layouts.app')

@section('content')

    <div class="container">

        <div class="card department-card">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h3 class="card-title">Role List</h3>

                <button type="button" class="btn btn-primary btn-sm px-3 rounded-pill" data-bs-toggle="modal"
                    data-bs-target="#addRoleModal">

                    Add Role

                </button>

            </div>

            <div class="card-body">

                @if(session('success'))

                    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">

                        <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert"
                            aria-live="assertive" aria-atomic="true">

                            <div class="d-flex">

                                <div class="toast-body">
                                    {{ session('success') }}
                                </div>

                                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast">
                                </button>

                            </div>

                        </div>

                    </div>

                @endif

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0 modern-table">

                        <thead>

                            <tr>

                                <th>No</th>

                                <th>Role Name</th>

                                <th width="180">Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($roles as $role)

                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $role->name }}</td>

                                    <td>

                                        <div class="d-flex gap-2">

                                            <button type="button" class="btn btn-primary btn-sm rounded-pill editRoleBtn"
                                                data-bs-toggle="modal" data-bs-target="#editRoleModal" data-id="{{ $role->id }}"
                                                data-name="{{ $role->name }}">

                                                Edit

                                            </button>

                                            <form action="{{ route('roles.destroy', $role->id) }}" method="POST">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm rounded-pill"
                                                    onclick="return confirm('Are you sure you want to delete this role?')">

                                                    Delete

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="3" class="text-center text-muted py-4">

                                        No Roles Found

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <!-- ================= Add Role Modal ================= -->

    <div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">

                        Add New Role

                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">

                    </button>

                </div>

                <div class="modal-body">

                    <form action="{{ route('roles.store') }}" method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">

                                Role Name

                            </label>

                            <input type="text" name="name" class="form-control" required>

                        </div>

                        <div class="text-end">



                            <button type="submit" class="btn btn-primary">

                                Save

                            </button>

                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                                Cancel

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <!-- ================= Edit Role Modal ================= -->

    <div class="modal fade" id="editRoleModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">

                        Edit Role

                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">

                    </button>

                </div>

                <div class="modal-body">

                    <form id="editRoleForm" method="POST">

                        @csrf

                        @method('PUT')

                        <div class="mb-3">

                            <label class="form-label">

                                Role Name

                            </label>

                            <input type="text" id="edit_role_name" name="name" class="form-control" required>

                        </div>

                        <div class="text-end">

                            

                            <button type="submit" class="btn btn-primary">

                                Update

                            </button>


                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                                Cancel

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

@endsection
