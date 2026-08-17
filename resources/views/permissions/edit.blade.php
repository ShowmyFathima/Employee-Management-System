@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header">
            <h3>Edit Permissions - {{ $role->name }}</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('permissions.update') }}" method="POST">

                @csrf

                <input type="hidden" name="role_id" value="{{ $role->id }}">

                <div class="row">

                    @foreach($permissions as $permission)

                        <div class="col-md-6 mb-3">

                            <div class="form-check">

                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    name="permissions[]"
                                    value="{{ $permission->name }}"
                                    id="permission_{{ $permission->id }}"
                                    {{ in_array($permission->name, $assignedPermissions) ? 'checked' : '' }}
                                >

                                <label
                                    class="form-check-label"
                                    for="permission_{{ $permission->id }}">

                                    {{ $permission->name }}

                                </label>

                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="mt-3">

                    <a href="{{ route('permissions.index') }}"
                       class="btn btn-secondary">

                        Cancel

                    </a>

                    <button type="submit"
                            class="btn btn-primary">

                        Update Permissions

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
