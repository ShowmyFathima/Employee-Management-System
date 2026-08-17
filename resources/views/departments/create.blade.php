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

                            {{-- Department Name --}}
                            <div class="mb-3">

                                <label for="name" class="form-label">

                                    Department Name

                                </label>

                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $department->name ?? '') }}" placeholder="Enter Department Name">

                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Department Code --}}
                            <div class="mb-3">

                                <label for="code" class="form-label">

                                    Department Code

                                </label>

                                <input type="text" name="code" id="code"
                                    class="form-control @error('code') is-invalid @enderror"
                                    value="{{ old('code', $department->code ?? '') }}" placeholder="Enter Department Code">

                                @error('code')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Description --}}
                            <div class="mb-3">

                                <label for="description" class="form-label">

                                    Description

                                </label>

                                <textarea name="description" id="description" rows="3"
                                    class="form-control">{{ old('description', $department->description ?? '') }}</textarea>

                            </div>

                            {{-- Status --}}
                            <div class="mb-3">

                                <label for="status" class="form-label">
                                    Status
                                </label>

                                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">

                                    <option value="">-- Select Status --</option>

                                    <option value="1" {{ old('status', $department->status ?? '') == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0" {{ old('status', $department->status ?? '') == 0 ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>

                                @error('status')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="department-form-actions">
                                <button type="submit" class="btn btn-primary department-save-btn">
                                    Save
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
