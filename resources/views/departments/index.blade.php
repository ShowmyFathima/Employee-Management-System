@extends('layouts.app')

@section('content')

    <div class="container">

        <div class="card department-card">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h3 class="card-title">Department List</h3>

                <a href="{{ route('departments.create') }}" class="btn btn-primary btn-sm px-3 rounded-pill">
                    Add Department
                </a>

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

                                <th>Name</th>

                                <th>Code</th>

                                <th width="180">Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($departments as $department)

                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $department->name }}</td>

                                    <td>{{ $department->code }}</td>

                                    <td>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <button type="button"
                                                class="btn btn-primary btn-sm px-3 rounded-pill editDepartmentBtn"
                                                data-bs-toggle="modal" data-bs-target="#editDepartmentModal"
                                                data-id="{{ $department->id }}" data-name="{{ $department->name }}"
                                                data-code="{{ $department->code }}"
                                                data-description="{{ $department->description }}"
                                                data-status="{{ $department->status }}">

                                                Edit

                                            </button>

                                            <form action="{{ route('departments.destroy', $department->id) }}" method="POST"
                                                class="d-inline">

                                                @csrf

                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm px-3 rounded-pill"
                                                    onclick="return confirm('Are you sure you want to delete this department?')">

                                                    Delete

                                                </button>

                                            </form>
                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4" class="text-center text-muted py-4">

                                        No Departments Found

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

            </div>

        </div>

    </div>

    <!-- Edit Department Modal -->

    <div class="modal fade" id="editDepartmentModal" tabindex="-1" aria-labelledby="editDepartmentModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title" id="editDepartmentModalLabel">
                        Edit Department
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <form id="editDepartmentForm" method="POST">

                        @csrf

                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Department Name</label>
                            <input type="text" id="edit_name" name="name" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Department Code</label>
                            <input type="text" id="edit_code" name="code" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea id="edit_description" name="description" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>

                            <select id="edit_status" name="status" class="form-select">

                                <option value="1">Active</option>
                                <option value="0">Inactive</option>

                            </select>
                        </div>

                        <div class="text-end">

                          

                            <button type="submit" class="btn btn-primary" ">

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
