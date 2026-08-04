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
                <div class="alert alert-success rounded-3 border-0">
                    {{ session('success') }}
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
                                        <a href="{{ route('departments.edit', $department->id) }}"
                                           class="btn btn-primary btn-sm px-3 rounded-pill">

                                            Edit

                                        </a>

                                        <form action="{{ route('departments.destroy', $department->id) }}"
                                              method="POST"
                                              class="d-inline">

                                            @csrf

                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm px-3 rounded-pill"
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

@endsection
