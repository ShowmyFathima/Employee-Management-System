@extends('layouts.app')

@section('content')

<div class="container">

    <!-- Role Selection -->
    <div class="mb-4">

        <label for="role" class="form-label mb-1">
            Select Role
        </label>

        <select
            name="role"
            id="role"
            class="form-select"
            style="max-width: 300px; height: 38px;">

            <option value="">
                Select Role
            </option>

            @foreach($roles as $role)

                <option value="{{ $role->id }}">
                    {{ $role->name }}
                </option>

            @endforeach

        </select>

    </div>


    <!-- Permission List -->
    <div class="card department-card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h3 class="card-title">
                Permission Management
            </h3>

        </div>

        <div class="card-body">

            <form
                action="{{ route('permissions.update') }}"
                method="POST">

                @csrf

                <input
                    type="hidden"
                    name="role_id"
                    id="selectedRoleId">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0 modern-table">

                        <thead>

                            <tr>

                                <th width="80">
                                    No
                                </th>

                                <th>
                                    Permission Name
                                </th>

                                <th width="120">
                                    Assign
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($permissions as $permission)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        {{ $permission->name }}
                                    </td>

                                    <td>

                                        <div class="form-check">

                                            <input
                                                class="form-check-input permission-checkbox"
                                                type="checkbox"
                                                name="permissions[]"
                                                value="{{ $permission->name }}"
                                                id="permission_{{ $permission->id }}">

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="3"
                                        class="text-center text-muted py-4">

                                        No Permissions Found

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="text-end mt-3">

                    <button
                        type="submit"
                        class="btn btn-primary rounded-pill px-4">

                        Save Permissions

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

    document.getElementById('role').addEventListener('change', function () {

        document.getElementById('selectedRoleId').value = this.value;

    });

</script>

@endsection
