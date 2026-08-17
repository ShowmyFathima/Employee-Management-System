@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card department-card">

        <!-- Header -->
        <div class="card-header d-flex justify-content-between align-items-center">

            <h3 class="card-title">
                Role & Permissions
            </h3>

            <a href="{{ route('permissions.create') }}"
                class="btn btn-primary btn-sm px-3 rounded-pill">

                Add Role & Permissions

            </a>

        </div>

        <!-- Body -->
        <div class="card-body">

            @if(session('success'))

                <div class="toast-container position-fixed top-0 end-0 p-3"
                    style="z-index: 9999;">

                    <div id="successToast"
                        class="toast align-items-center text-bg-success border-0"
                        role="alert"
                        aria-live="assertive"
                        aria-atomic="true">

                        <div class="d-flex">

                            <div class="toast-body">
                                {{ session('success') }}
                            </div>

                            <button type="button"
                                class="btn-close btn-close-white me-2 m-auto"
                                data-bs-dismiss="toast">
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

                            <th>Permission Count</th>

                            <th width="300">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($roles as $role)

                            <tr>

                                <!-- No -->

                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                <!-- Role Name -->

                                <td>

                                    <strong>
                                        {{ $role->name }}
                                    </strong>

                                </td>


                                <!-- Permission Count -->

                                <td>

                                    {{ $role->permissions->count() }}

                                    {{ $role->permissions->count() == 1 ? 'Permission' : 'Permissions' }}

                                </td>


                                <!-- Actions -->

                                <td>

                                    <div class="d-flex gap-2 flex-wrap">

                                        <!-- View All -->

                                        <button
                                            type="button"
                                            class="btn btn-info btn-sm px-3 rounded-pill"
                                            data-bs-toggle="modal"
                                            data-bs-target="#viewPermissionModal{{ $role->id }}">

                                            View All

                                        </button>


                                        <!-- Edit -->

                                        <a href="{{ route('permissions.edit', $role->id) }}"
                                            class="btn btn-primary btn-sm px-3 rounded-pill">

                                            Edit

                                        </a>


                                        <!-- Delete -->

                                        <form
                                            action="{{ route('permissions.destroy', $role->id) }}"
                                            method="post"
                                            class="d-inline">

                                            @csrf

                                             @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm px-3 rounded-pill"
                                                onclick="return confirm('Are you sure you want to delete permissions for this role?')">

                                                Delete

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>


                            <!-- View All Modal -->

                            <div class="modal fade"
                                id="viewPermissionModal{{ $role->id }}"
                                tabindex="-1"
                                aria-hidden="true">

                                <div class="modal-dialog modal-lg">

                                    <div class="modal-content">

                                        <div class="modal-header">

                                            <h5 class="modal-title">

                                                {{ $role->name }} - Permissions

                                            </h5>

                                            <button
                                                type="button"
                                                class="btn-close"
                                                data-bs-dismiss="modal">

                                            </button>

                                        </div>

                                        <div class="modal-body">

                                            @if($role->permissions->count() > 0)

                                                <div class="row">

                                                    @foreach($role->permissions as $permission)

                                                        <div class="col-md-6 mb-2">

                                                            <div class="border rounded-3 p-2">

                                                                <i class="bi bi-check-circle text-success me-2"></i>

                                                                {{ $permission->name }}

                                                            </div>

                                                        </div>

                                                    @endforeach

                                                </div>

                                            @else

                                                <div class="text-center text-muted py-4">

                                                    No Permissions Assigned

                                                </div>

                                            @endif

                                        </div>

                                        <div class="modal-footer">

                                            <button
                                                type="button"
                                                class="btn btn-secondary"
                                                data-bs-dismiss="modal">

                                                Close

                                            </button>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @empty

                            <tr>

                                <td
                                    colspan="4"
                                    class="text-center text-muted py-4">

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

@endsection
