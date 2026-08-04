{{-- Department Name --}}
<div class="mb-3">

    <label for="name" class="form-label">

        Department Name

    </label>

    <input
        type="text"
        name="name"
        id="name"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $department->name ?? '') }}"
        placeholder="Enter Department Name">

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

    <input
        type="text"
        name="code"
        id="code"
        class="form-control @error('code') is-invalid @enderror"
        value="{{ old('code', $department->code ?? '') }}"
        placeholder="Enter Department Code">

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

    <textarea
        name="description"
        id="description"
        rows="3"
        class="form-control">{{ old('description', $department->description ?? '') }}</textarea>

</div>

{{-- Status --}}
<div class="mb-3">

    <label for="status" class="form-label">
        Status
    </label>

    <select
        name="status"
        id="status"
        class="form-select @error('status') is-invalid @enderror">

        <option value="">-- Select Status --</option>

        <option value="1"
            {{ old('status', $department->status ?? '') == 1 ? 'selected' : '' }}>
            Active
        </option>

        <option value="0"
            {{ old('status', $department->status ?? '') == 0 ? 'selected' : '' }}>
            Inactive
        </option>

    </select>

    @error('status')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>
