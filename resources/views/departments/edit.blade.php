@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card">

        <div class="card-header">

            <h3>Edit Department</h3>

        </div>

        <div class="card-body">

            <form action="{{ route('departments.update', $department->id) }}" method="POST">

                @csrf

                @method('PUT')

                @include('departments.form')

                <button type="submit" class="btn btn-primary">

                    Update

                </button>

                <a href="{{ route('departments.index') }}"
                   class="btn btn-secondary">

                    Cancel

                </a>

            </form>

        </div>

    </div>

</div>

@endsection
