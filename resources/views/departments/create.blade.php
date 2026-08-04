@extends('layouts.app')

@section('content')

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="card department-create-card">

                <div class="card-header department-create-header">
                    <h3 class="mb-0">Create Department</h3>
                </div>

                <div class="card-body department-create-body">

                    <form action="{{ route('departments.store') }}" method="POST" class="department-create-form">

                        @csrf

                        @include('departments.form')

                        <div class="department-form-actions">
                            <button type="submit" class="btn btn-primary department-save-btn">
                                Save Department
                            </button>

                            <a href="{{ route('departments.index') }}"
                               class="btn btn-outline-secondary department-cancel-btn">
                                Cancel
                            </a>
                        </div>

                    </form>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection
