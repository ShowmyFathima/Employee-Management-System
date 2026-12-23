@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card department-card">

        {{-- Header --}}
        <div class="card-header d-flex justify-content-between align-items-center">

            <h3 class="card-title">
                Designation List
            </h3>

            <button
                type="button"
                class="btn btn-primary btn-sm px-3 rounded-pill"
                data-bs-toggle="modal"
                data-bs-target="#addDesignationModal"
            >
                Add Designation
            </button>

        </div>


        {{-- Body --}}
        <div class="card-body">

            {{-- Success Message --}}
            @if(session('success'))

                <div
                    class="toast-container position-fixed top-0 end-0 p-3"
                    style="z-index: 9999;"
                >

                    <div
                        id="successToast"
                        class="toast align-items-center text-bg-success border-0"
                        role="alert"
                        aria-live="assertive"
                        aria-atomic="true"
                    >

                        <div class="d-flex">

                            <div class="toast-body">
                                {{ session('success') }}
                            </div>

                            <button
                                type="button"
                                class="btn-close btn-close-white me-2 m-auto"
                                data-bs-dismiss="toast"
                            >
                            </button>

                        </div>

                    </div>

                </div>

            @endif


            {{-- Designation Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0 modern-table">

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Department</th>

                            <th>Name</th>

                            <th>Description</th>

                            {{-- <th>Status</th> --}}

                            <th width="180">Action</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($designations as $designation)

                            <tr>

                                {{-- No --}}
                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                {{-- Department --}}
                                <td>
                                    {{ $designation->department->name ?? 'N/A' }}
                                </td>


                                {{-- Designation Name --}}
                                <td>
                                    {{ $designation->name }}
                                </td>


                                {{-- Description --}}
                                <td>
                                    {{ $designation->description ?? '-' }}
                                </td>


                                {{-- Status --}}
                                {{-- <td>

                                    @if($designation->status === 'active')

                                        <span class="badge bg-success">
                                            Active
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            Inactive
                                        </span>

                                    @endif

                                </td> --}}


                                {{-- Action --}}
                                <td>

                                    <div class="d-flex gap-2 flex-wrap">

                                        {{-- Edit --}}
                                        <button
                                            type="button"
                                            class="btn btn-primary btn-sm px-3 rounded-pill editDesignationBtn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editDesignationModal"

                                            data-id="{{ $designation->id }}"
                                            data-department="{{ $designation->department_id }}"
                                            data-name="{{ $designation->name }}"
                                            data-description="{{ $designation->description }}"
                                            data-status="{{ $designation->status }}"
                                        >
                                            Edit
                                        </button>


                                        {{-- Delete --}}
                                        <form
                                            action="{{ route('designations.destroy', $designation->id) }}"
                                            method="POST"
                                            class="d-inline"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm px-3 rounded-pill"
                                                onclick="return confirm('Are you sure you want to delete this designation?')"
                                            >
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="6"
                                    class="text-center text-muted py-4"
                                >
                                    No Designations Found
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>



{{-- ====================================================== --}}
{{-- ADD DESIGNATION MODAL --}}
{{-- ====================================================== --}}

<div
    class="modal fade"
    id="addDesignationModal"
    tabindex="-1"
    aria-labelledby="addDesignationModalLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content">


            {{-- Modal Header --}}
            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="addDesignationModalLabel"
                >
                    Add Designation
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                >
                </button>

            </div>


            {{-- Modal Body --}}
            <div class="modal-body">

                <form
                    action="{{ route('designations.store') }}"
                    method="POST"
                >

                    @csrf


                    {{-- Department --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Department
                        </label>

                        <select
                            name="department_id"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Select Department
                            </option>

                            @foreach($departments as $department)

                                <option value="{{ $department->id }}">
                                    {{ $department->name }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Designation Name --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Designation Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Enter designation name"
                            required
                        >

                    </div>


                    {{-- Description --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                            rows="3"
                            placeholder="Enter description"
                        ></textarea>

                    </div>


                    {{-- Status --}}
                    {{-- <div class="mb-3">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-select"
                            required
                        >

                            <option value="active">
                                Active
                            </option>

                            <option value="inactive">
                                Inactive
                            </option>

                        </select>

                    </div> --}}


                    {{-- Buttons --}}
                    <div class="text-end">

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Save
                        </button>

                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >
                            Cancel
                        </button>

                        

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>



{{-- ====================================================== --}}
{{-- EDIT DESIGNATION MODAL --}}
{{-- ====================================================== --}}

<div
    class="modal fade"
    id="editDesignationModal"
    tabindex="-1"
    aria-labelledby="editDesignationModalLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content">


            {{-- Modal Header --}}
            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="editDesignationModalLabel"
                >
                    Edit Designation
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                >
                </button>

            </div>


            {{-- Modal Body --}}
            <div class="modal-body">

                <form
                    id="editDesignationForm"
                    method="POST"
                >

                    @csrf

                    @method('PUT')


                    {{-- Department --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Department
                        </label>

                        <select
                            id="edit_department_id"
                            name="department_id"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Select Department
                            </option>

                            @foreach($departments as $department)

                                <option value="{{ $department->id }}">
                                    {{ $department->name }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Designation Name --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Designation Name
                        </label>

                        <input
                            type="text"
                            id="edit_name"
                            name="name"
                            class="form-control"
                            required
                        >

                    </div>


                    {{-- Description --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            id="edit_description"
                            name="description"
                            class="form-control"
                            rows="3"
                        ></textarea>

                    </div>


                    {{-- Status
                    <div class="mb-3">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            id="edit_status"
                            name="status"
                            class="form-select"
                            required
                        >

                            <option value="active">
                                Active
                            </option>

                            <option value="inactive">
                                Inactive
                            </option>

                        </select>

                    </div> --}}


                    {{-- Buttons --}}
                    <div class="text-end">

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Update
                        </button>

                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >
                            Cancel
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>



{{-- ====================================================== --}}
{{-- JAVASCRIPT --}}
{{-- ====================================================== --}}

<script>

document.addEventListener('DOMContentLoaded', function () {


    /*
    |--------------------------------------------------------------------------
    | Edit Designation
    |--------------------------------------------------------------------------
    */

    const editButtons =
        document.querySelectorAll('.editDesignationBtn');

    const editForm =
        document.getElementById('editDesignationForm');

    const editDepartment =
        document.getElementById('edit_department_id');

    const editName =
        document.getElementById('edit_name');

    const editDescription =
        document.getElementById('edit_description');

    const editStatus =
        document.getElementById('edit_status');


    editButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const id =
                this.dataset.id;

            const department =
                this.dataset.department;

            const name =
                this.dataset.name;

            const description =
                this.dataset.description;

            const status =
                this.dataset.status;


            // Set form action
            editForm.action =
                '/designations/' + id;


            // Set values
            editDepartment.value =
                department;

            editName.value =
                name;

            editDescription.value =
                description;

            editStatus.value =
                status;

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Success Toast
    |--------------------------------------------------------------------------
    */

    const successToast =
        document.getElementById('successToast');

    if (successToast) {

        const toast =
            new bootstrap.Toast(successToast);

        toast.show();

    }

});

</script>

@endsection
