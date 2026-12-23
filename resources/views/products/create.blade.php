@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-3" style="background-color: #f8fafc; min-height: 100vh;">
    <!-- Page Header and Breadcrumbs matching screenshot -->
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #1e293b; font-size: 1.4rem;">Add Product</h4>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none text-muted">Products</a></li>
                <li class="breadcrumb-item active text-primary fw-medium" aria-current="page">Add Product</li>
            </ol>
        </nav>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 d-flex align-items-center mb-3" role="alert">
            <i class="bi bi-check-circle-fill fs-5 me-2 text-success"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 d-flex align-items-center mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5 me-2 text-danger"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-3" role="alert">
            <div class="d-flex align-items-center mb-1">
                <i class="bi bi-exclamation-octagon-fill fs-5 me-2 text-danger"></i>
                <strong>Please fix the errors below:</strong>
            </div>
            <ul class="mb-0 ps-4 text-danger" style="font-size: 0.9rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" id="addProductForm">
        @csrf

        <!-- ==========================================
             SECTION A: Basic Product Information
             ========================================== -->
        <div class="card bg-white border-0 shadow-sm rounded-3 mb-4" style="border: 1px solid #e2e8f0 !important;">
            <div class="card-body p-4">
                <div class="row g-4">
                    <!-- Left: Basic Form Fields (col-lg-9) -->
                    <div class="col-lg-9 col-md-8">
                        <div class="row g-3">
                            <!-- Product Name -->
                            <div class="col-md-6">
                                <label for="product_name" class="form-label fw-medium text-secondary" style="font-size: 0.875rem;">
                                    Product Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('product_name') is-invalid @enderror"
                                       id="product_name"
                                       name="product_name"
                                       value="{{ old('product_name') }}"
                                       placeholder="Product Name"
                                       required>
                                @error('product_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Product SKU -->
                            <div class="col-md-6">
                                <label for="sku" class="form-label fw-medium text-secondary" style="font-size: 0.875rem;">
                                    Product SKU
                                </label>
                                <input type="text"
                                       class="form-control @error('sku') is-invalid @enderror"
                                       id="sku"
                                       name="sku"
                                       value="{{ old('sku') }}"
                                       placeholder="Product SKU">
                                @error('sku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Product Unit with Add Button -->
                            <div class="col-md-6">
                                <label for="unit_id" class="form-label fw-medium text-secondary" style="font-size: 0.875rem;">
                                    Product Unit <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <select class="form-select @error('unit_id') is-invalid @enderror"
                                            id="unit_id"
                                            name="unit_id"
                                            required>
                                        <option value="">Select Unit</option>
                                        @foreach($units as $unit)
                                            <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                                {{ $unit->name }} {{ $unit->short_name ? "({$unit->short_name})" : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-primary d-flex align-items-center justify-content-center px-3"
                                            type="button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#quickUnitModal"
                                            title="Add Unit"
                                            style="background-color: #0077ff; border-color: #0077ff;">
                                        <i class="bi bi-plus-lg text-white"></i>
                                    </button>
                                </div>
                                @error('unit_id')
                                    <div class="text-danger" style="font-size: 0.85rem; margin-top: 4px;">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Main Category with Add Button -->
                            <div class="col-md-6">
                                <label for="category_id" class="form-label fw-medium text-secondary" style="font-size: 0.875rem;">
                                    Main Category <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <select class="form-select @error('category_id') is-invalid @enderror"
                                            id="category_id"
                                            name="category_id"
                                            required>
                                        <option value="">Select Main Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-primary d-flex align-items-center justify-content-center px-3"
                                            type="button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#quickCategoryModal"
                                            title="Add Category"
                                            style="background-color: #0077ff; border-color: #0077ff;">
                                        <i class="bi bi-plus-lg text-white"></i>
                                    </button>
                                </div>
                                @error('category_id')
                                    <div class="text-danger" style="font-size: 0.85rem; margin-top: 4px;">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Business Locations (Multi-select) -->
                            <div class="col-12">
                                <label for="business_locations" class="form-label fw-medium text-secondary" style="font-size: 0.875rem;">
                                    Business Locations <span class="text-danger">*</span>
                                </label>
                                <div class="p-2 border rounded-3 bg-white" style="border-color: #cbd5e1 !important;">
                                    <div class="d-flex flex-wrap gap-2 align-items-center">
                                        @foreach($businessLocations as $loc)
                                            @php
                                                $isSelected = is_array(old('business_locations'))
                                                    ? in_array($loc->id, old('business_locations'))
                                                    : ($loop->first || $loc->name === 'Grocery Hub');
                                            @endphp
                                            <div class="form-check form-check-inline m-0">
                                                <input class="btn-check"
                                                       type="checkbox"
                                                       name="business_locations[]"
                                                       value="{{ $loc->id }}"
                                                       id="loc_{{ $loc->id }}"
                                                       {{ $isSelected ? 'checked' : '' }}>
                                                <label class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1"
                                                       for="loc_{{ $loc->id }}"
                                                       style="font-size: 0.85rem;">
                                                    <span>{{ $loc->name }}</span>
                                                    <i class="bi bi-check2"></i>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                @error('business_locations')
                                    <div class="text-danger" style="font-size: 0.85rem; margin-top: 4px;">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Manage Stock & Alert Quantity -->
                            <div class="col-md-6 d-flex align-items-center pt-2">
                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="manage_stock"
                                           value="1"
                                           id="manage_stock"
                                           {{ old('manage_stock', '1') == '1' ? 'checked' : '' }}
                                           onchange="toggleAlertQuantity()">
                                    <label class="form-check-label fw-medium text-dark" for="manage_stock" style="font-size: 0.9rem;">
                                        Manage Stock?
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="alert_quantity" class="form-label fw-medium text-secondary" style="font-size: 0.875rem;">
                                    Alert Quantity
                                </label>
                                <input type="number"
                                       step="1"
                                       min="0"
                                       class="form-control @error('alert_quantity') is-invalid @enderror"
                                       id="alert_quantity"
                                       name="alert_quantity"
                                       value="{{ old('alert_quantity', 0) }}"
                                       placeholder="0">
                                @error('alert_quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Right: Product Image Box (col-lg-3 matching screenshot) -->
                    <div class="col-lg-3 col-md-4">
                        <label class="form-label fw-medium text-secondary" style="font-size: 0.875rem;">
                            Product image
                        </label>
                        <div class="border rounded-3 p-3 text-center d-flex flex-column align-items-center justify-content-center"
                             style="min-height: 220px; background: #fafafa; border: 1.5px dashed #cbd5e1 !important; position: relative;">

                            <!-- Image Preview Element -->
                            <div id="imagePreviewContainer" style="display: none; width: 100%; max-height: 150px; overflow: hidden; margin-bottom: 12px; border-radius: 8px;">
                                <img id="imagePreview" src="#" alt="Preview" class="img-fluid rounded" style="max-height: 140px; object-fit: contain;">
                            </div>

                            <!-- Default Placeholder when no image -->
                            <div id="imagePlaceholder" class="text-center my-3">
                                <div class="text-muted mb-2">
                                    <i class="bi bi-images" style="font-size: 3.5rem; color: #94a3b8;"></i>
                                </div>
                                <span class="text-muted fw-normal" style="font-size: 0.85rem;">No Product Image Available</span>
                            </div>

                            <!-- Tap to Add Photo Button -->
                            <label for="product_image" class="btn btn-dark btn-sm rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2 mt-auto" style="background-color: #2e384d; border-color: #2e384d; cursor: pointer; font-size: 0.8rem;">
                                <i class="bi bi-camera-fill"></i>
                                <span>Tap to add photo</span>
                            </label>
                            <input type="file"
                                   id="product_image"
                                   name="product_image"
                                   accept="image/jpeg,image/png,image/jpg,image/webp"
                                   class="d-none"
                                   onchange="previewProductImage(this)">
                        </div>
                        @error('product_image')
                            <div class="text-danger mt-1 text-center" style="font-size: 0.8rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             SECTION B: Additional Product Options
             ========================================== -->
        <div class="card bg-white border-0 shadow-sm rounded-3 mb-4" style="border: 1px solid #e2e8f0 !important;">
            <div class="card-body p-4">
                <div class="row g-3 mb-3">
                    <!-- Checkbox 1: Enable Description / Serial -->
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="description_enabled"
                                   value="1"
                                   id="description_enabled"
                                   {{ old('description_enabled') ? 'checked' : '' }}
                                   onchange="toggleDescriptionSection()">
                            <label class="form-check-label fw-medium text-dark" for="description_enabled" style="font-size: 0.875rem;">
                                Enable Product description, IMEI or Serial Number
                            </label>
                        </div>
                    </div>

                    <!-- Checkbox 2: Not for selling -->
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="not_for_selling"
                                   value="1"
                                   id="not_for_selling"
                                   {{ old('not_for_selling') ? 'checked' : '' }}>
                            <label class="form-check-label fw-medium text-dark" for="not_for_selling" style="font-size: 0.875rem;">
                                Not for selling
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Conditional Description / IMEI inputs -->
                <div id="descriptionFields" class="row g-3 mb-3 {{ old('description_enabled') ? '' : 'd-none' }}">
                    <div class="col-md-8">
                        <label for="description" class="form-label text-secondary fw-medium" style="font-size: 0.85rem;">
                            Product Description
                        </label>
                        <textarea class="form-control"
                                  id="description"
                                  name="description"
                                  rows="2"
                                  placeholder="Enter detailed product description...">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label for="imei_or_serial_number" class="form-label text-secondary fw-medium" style="font-size: 0.85rem;">
                            IMEI or Serial Number
                        </label>
                        <input type="text"
                               class="form-control"
                               id="imei_or_serial_number"
                               name="imei_or_serial_number"
                               value="{{ old('imei_or_serial_number') }}"
                               placeholder="e.g. SN-89218204">
                        <input type="hidden" name="imei_or_serial_enabled" id="imei_or_serial_enabled" value="{{ old('description_enabled') ? '1' : '0' }}">
                    </div>
                </div>

                <!-- Accordion / Expandable: Optional Packaging Details -->
                <div class="accordion border rounded-3" id="packagingAccordion" style="border-color: #e2e8f0 !important;">
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header" id="headingPackaging">
                            <button class="accordion-button collapsed bg-white text-dark fw-medium py-2 px-3 shadow-none"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapsePackaging"
                                    aria-expanded="false"
                                    aria-controls="collapsePackaging"
                                    style="font-size: 0.875rem; border-radius: 8px;">
                                Optional Packaging Details
                            </button>
                        </h2>
                        <div id="collapsePackaging"
                             class="accordion-collapse collapse"
                             aria-labelledby="headingPackaging"
                             data-bs-parent="#packagingAccordion">
                            <div class="accordion-body bg-light rounded-bottom-3 p-3">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="secondary_unit_id" class="form-label text-secondary fw-medium" style="font-size: 0.85rem;">
                                            Secondary Unit (Optional)
                                        </label>
                                        <select class="form-select form-select-sm" id="secondary_unit_id" name="secondary_unit_id">
                                            <option value="">-- None --</option>
                                            @foreach($units as $unit)
                                                <option value="{{ $unit->id }}" {{ old('secondary_unit_id') == $unit->id ? 'selected' : '' }}>
                                                    {{ $unit->name }} ({{ $unit->short_name }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="packaging_quantity" class="form-label text-secondary fw-medium" style="font-size: 0.85rem;">
                                            Packaging Conversion Quantity
                                        </label>
                                        <input type="number"
                                               step="0.01"
                                               min="0"
                                               class="form-control form-control-sm"
                                               id="packaging_quantity"
                                               name="packaging_quantity"
                                               value="{{ old('packaging_quantity') }}"
                                               placeholder="e.g. 12 (1 Box = 12 Pieces)">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             SECTION C: Tax and Pricing
             ========================================== -->
        <div class="card bg-white border-0 shadow-sm rounded-3 mb-4" style="border: 1px solid #e2e8f0 !important;">
            <div class="card-body p-4">
                <!-- Applicable Tax and Selling Price Tax Type side-by-side -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="applicable_tax_id" class="form-label fw-medium text-secondary" style="font-size: 0.875rem;">
                            Applicable Tax
                        </label>
                        <select class="form-select @error('applicable_tax_id') is-invalid @enderror"
                                id="applicable_tax_id"
                                name="applicable_tax_id"
                                onchange="calculatePricing()">
                            <option value="" data-rate="0">-- Choose Tax or None --</option>
                            @foreach($taxes as $tax)
                                <option value="{{ $tax->id }}"
                                        data-rate="{{ $tax->rate }}"
                                        {{ old('applicable_tax_id') == $tax->id ? 'selected' : '' }}>
                                    {{ $tax->name }} ({{ number_format($tax->rate, 2) }}%)
                                </option>
                            @endforeach
                        </select>
                        @error('applicable_tax_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="selling_price_tax_type" class="form-label fw-medium text-secondary" style="font-size: 0.875rem;">
                            Selling Price Tax Type <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('selling_price_tax_type') is-invalid @enderror"
                                id="selling_price_tax_type"
                                name="selling_price_tax_type"
                                required
                                onchange="calculatePricing()">
                            <option value="exclusive" {{ old('selling_price_tax_type', 'exclusive') == 'exclusive' ? 'selected' : '' }}>Exclusive</option>
                            <option value="inclusive" {{ old('selling_price_tax_type', 'inclusive') == 'inclusive' ? 'selected' : '' }}>Inclusive</option>
                        </select>
                        @error('selling_price_tax_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Helper Text matching screenshot -->
                <p class="text-muted mb-3" style="font-size: 0.825rem;">
                    Select a tax rate to auto-populate the Tax Percent field
                </p>

                <!-- Responsive Pricing Table with Sage Green Header -->
                <div class="table-responsive rounded-3 overflow-hidden border" style="border-color: #cbd5e1 !important;">
                    <table class="table mb-0 align-middle">
                        <thead style="background-color: #d6e8db;">
                            <tr>
                                <th class="py-2 px-3 fw-bold text-dark" style="font-size: 0.875rem; width: 25%;">Cost Price</th>
                                <th class="py-2 px-3 fw-bold text-dark" style="font-size: 0.875rem; width: 25%;">Retail Price</th>
                                <th class="py-2 px-3 fw-bold text-dark" style="font-size: 0.875rem; width: 25%;">Max Retail Price <small class="fw-normal text-muted">(optional)</small></th>
                                <th class="py-2 px-3 fw-bold text-dark" style="font-size: 0.875rem; width: 25%;">Tax Percent</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            <tr>
                                <!-- Cost Price -->
                                <td class="p-3">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted border-end-0" style="font-size: 0.85rem;">Rs.</span>
                                        <input type="number"
                                               step="0.01"
                                               min="0"
                                               class="form-control border-start-0 ps-1 @error('cost_price') is-invalid @enderror"
                                               id="cost_price"
                                               name="cost_price"
                                               value="{{ old('cost_price', '0.00') }}"
                                               placeholder=".00"
                                               required>
                                    </div>
                                    @error('cost_price')
                                        <div class="text-danger" style="font-size: 0.8rem; margin-top: 2px;">{{ $message }}</div>
                                    @enderror
                                </td>

                                <!-- Retail Price -->
                                <td class="p-3">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted border-end-0" style="font-size: 0.85rem;">Rs.</span>
                                        <input type="number"
                                               step="0.01"
                                               min="0"
                                               class="form-control border-start-0 ps-1 @error('retail_price') is-invalid @enderror"
                                               id="retail_price"
                                               name="retail_price"
                                               value="{{ old('retail_price', '0.00') }}"
                                               placeholder=".00"
                                               required
                                               oninput="calculatePricing()">
                                    </div>
                                    @error('retail_price')
                                        <div class="text-danger" style="font-size: 0.8rem; margin-top: 2px;">{{ $message }}</div>
                                    @enderror
                                </td>

                                <!-- Max Retail Price -->
                                <td class="p-3">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted border-end-0" style="font-size: 0.85rem;">Rs.</span>
                                        <input type="number"
                                               step="0.01"
                                               min="0"
                                               class="form-control border-start-0 ps-1 @error('max_retail_price') is-invalid @enderror"
                                               id="max_retail_price"
                                               name="max_retail_price"
                                               value="{{ old('max_retail_price') }}"
                                               placeholder=".00">
                                    </div>
                                    @error('max_retail_price')
                                        <div class="text-danger" style="font-size: 0.8rem; margin-top: 2px;">{{ $message }}</div>
                                    @enderror
                                </td>

                                <!-- Tax Percent (Auto Populated) -->
                                <td class="p-3">
                                    <input type="text"
                                           class="form-control bg-light text-muted"
                                           id="tax_percent_display"
                                           value="{{ old('tax_percent', '--') }}"
                                           placeholder="--"
                                           readonly>
                                    <input type="hidden"
                                           id="tax_percent"
                                           name="tax_percent"
                                           value="{{ old('tax_percent', '0') }}">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Dynamic Real-Time Pricing Summary Badge -->
                <div class="mt-3 p-2 rounded-3 bg-light d-flex flex-wrap align-items-center justify-content-between gap-2" id="pricingBreakdownContainer" style="border: 1px dashed #cbd5e1; font-size: 0.85rem;">
                    <div>
                        <span class="text-muted">Calculated Final Selling Price:</span>
                        <strong class="text-primary ms-1" id="displayFinalPrice">Rs. 0.00</strong>
                    </div>
                    <div class="text-muted">
                        Tax Amount: <span class="fw-semibold text-dark" id="displayTaxAmount">Rs. 0.00</span> |
                        Mode: <span class="badge bg-secondary" id="displayTaxMode">Exclusive</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             SECTION D: Restaurant Modifiers
             ========================================== -->
        <div class="card bg-white border-0 shadow-sm rounded-3 mb-4" style="border: 1px solid #e2e8f0 !important;">
            <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="fw-medium text-dark" style="font-size: 0.9rem;">
                    <strong>Restaurant Modifiers</strong> — Size / Combo options for Restaurant POS
                </div>
                <div>
                    <a href="{{ route('products.modifiers') }}" target="_blank" class="btn btn-outline-primary btn-sm px-3 py-1 rounded-2 fw-medium" style="border-color: #3b82f6; color: #2563eb;">
                        Open Restaurant Modifiers
                    </a>
                </div>
            </div>
        </div>

        <!-- ==========================================
             SECTION E: Bottom Action Buttons (Centered)
             ========================================== -->
        <div class="d-flex flex-wrap align-items-center justify-content-center gap-3 my-4">
            <!-- Save & Opening Stock -->
            <button type="submit"
                    name="action"
                    value="save_and_opening_stock"
                    class="btn px-4 py-2 text-white fw-medium rounded-2 submit-btn"
                    style="background-color: #8fa0af; border: none; font-size: 0.875rem;">
                <span class="btn-text">Save & Opening Stock</span>
                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            </button>

            <!-- Save & Add Another -->
            <button type="submit"
                    name="action"
                    value="save_and_add_another"
                    class="btn px-4 py-2 text-white fw-medium rounded-2 submit-btn"
                    style="background-color: #8fa0af; border: none; font-size: 0.875rem;">
                <span class="btn-text">Save & Add Another</span>
                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            </button>

            <!-- Save -->
            <button type="submit"
                    name="action"
                    value="save"
                    class="btn px-4 py-2 text-white fw-medium rounded-2 submit-btn"
                    style="background-color: #8fa0af; border: none; font-size: 0.875rem;">
                <span class="btn-text">Save</span>
                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            </button>
        </div>
    </form>

    <!-- Footer matching screenshot -->
    <footer class="text-center text-muted py-4" style="font-size: 0.775rem; letter-spacing: 0.5px;">
        COPYRIGHT &copy; 2026 MARAZIN PVT LTD.
    </footer>
</div>

<!-- ==========================================
     QUICK ADD UNIT MODAL (AJAX)
     ========================================== -->
<div class="modal fade" id="quickUnitModal" tabindex="-1" aria-labelledby="quickUnitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white py-2 px-3">
                <h6 class="modal-title fw-bold" id="quickUnitModalLabel">Add New Unit</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="quickUnitForm">
                <div class="modal-body p-3">
                    <div id="unitModalAlert" class="alert alert-danger d-none py-1 px-2" style="font-size: 0.85rem;"></div>
                    <div class="mb-3">
                        <label for="modal_unit_name" class="form-label fw-medium text-dark" style="font-size: 0.85rem;">Unit Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="modal_unit_name" placeholder="e.g. Kilogram, Dozen, Carton" required>
                    </div>
                    <div class="mb-2">
                        <label for="modal_unit_short_name" class="form-label fw-medium text-dark" style="font-size: 0.85rem;">Short Name / Code</label>
                        <input type="text" class="form-control form-control-sm" id="modal_unit_short_name" placeholder="e.g. kg, dz, ctn">
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 px-3">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3" id="saveUnitBtn">Save Unit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==========================================
     QUICK ADD CATEGORY MODAL (AJAX)
     ========================================== -->
<div class="modal fade" id="quickCategoryModal" tabindex="-1" aria-labelledby="quickCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white py-2 px-3">
                <h6 class="modal-title fw-bold" id="quickCategoryModalLabel">Add New Main Category</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="quickCategoryForm">
                <div class="modal-body p-3">
                    <div id="categoryModalAlert" class="alert alert-danger d-none py-1 px-2" style="font-size: 0.85rem;"></div>
                    <div class="mb-3">
                        <label for="modal_category_name" class="form-label fw-medium text-dark" style="font-size: 0.85rem;">Category Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="modal_category_name" placeholder="e.g. Bakery, Fresh Produce, Dairy" required>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 px-3">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3" id="saveCategoryBtn">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==========================================
     FRONTEND JAVASCRIPT LOGIC
     ========================================== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    toggleAlertQuantity();
    calculatePricing();

    // Prevent duplicate form submissions
    var form = document.getElementById('addProductForm');
    form.addEventListener('submit', function (e) {
        var buttons = document.querySelectorAll('.submit-btn');
        buttons.forEach(function (btn) {
            btn.disabled = true;
            var text = btn.querySelector('.btn-text');
            var spinner = btn.querySelector('.spinner-border');
            if (text && spinner) {
                spinner.classList.remove('d-none');
            }
        });
    });

    // AJAX Quick Add Unit
    document.getElementById('quickUnitForm').addEventListener('submit', function (e) {
        e.preventDefault();
        var nameInput = document.getElementById('modal_unit_name');
        var shortInput = document.getElementById('modal_unit_short_name');
        var alertBox = document.getElementById('unitModalAlert');
        var saveBtn = document.getElementById('saveUnitBtn');

        alertBox.classList.add('d-none');
        saveBtn.disabled = true;

        fetch("{{ route('products.quick_unit') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                name: nameInput.value,
                short_name: shortInput.value
            })
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            saveBtn.disabled = false;
            if (data.success && data.unit) {
                var select = document.getElementById('unit_id');
                var opt = document.createElement('option');
                opt.value = data.unit.id;
                opt.textContent = data.unit.name + (data.unit.short_name ? ' (' + data.unit.short_name + ')' : '');
                opt.selected = true;
                select.appendChild(opt);

                var modalEl = document.getElementById('quickUnitModal');
                var modal = bootstrap.Modal.getInstance(modalEl);
                modal.hide();
                nameInput.value = '';
                shortInput.value = '';
            } else {
                alertBox.textContent = data.message || 'Error creating unit.';
                alertBox.classList.remove('d-none');
            }
        })
        .catch(function(err) {
            saveBtn.disabled = false;
            alertBox.textContent = 'Server error or duplicate unit.';
            alertBox.classList.remove('d-none');
        });
    });

    // AJAX Quick Add Category
    document.getElementById('quickCategoryForm').addEventListener('submit', function (e) {
        e.preventDefault();
        var nameInput = document.getElementById('modal_category_name');
        var alertBox = document.getElementById('categoryModalAlert');
        var saveBtn = document.getElementById('saveCategoryBtn');

        alertBox.classList.add('d-none');
        saveBtn.disabled = true;

        fetch("{{ route('products.quick_category') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                name: nameInput.value
            })
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            saveBtn.disabled = false;
            if (data.success && data.category) {
                var select = document.getElementById('category_id');
                var opt = document.createElement('option');
                opt.value = data.category.id;
                opt.textContent = data.category.name;
                opt.selected = true;
                select.appendChild(opt);

                var modalEl = document.getElementById('quickCategoryModal');
                var modal = bootstrap.Modal.getInstance(modalEl);
                modal.hide();
                nameInput.value = '';
            } else {
                alertBox.textContent = data.message || 'Error creating category.';
                alertBox.classList.remove('d-none');
            }
        })
        .catch(function(err) {
            saveBtn.disabled = false;
            alertBox.textContent = 'Server error or duplicate category.';
            alertBox.classList.remove('d-none');
        });
    });
});

/**
 * Enable/Disable Alert Quantity based on Manage Stock checkbox
 */
function toggleAlertQuantity() {
    var manageStock = document.getElementById('manage_stock');
    var alertQty = document.getElementById('alert_quantity');

    if (manageStock && alertQty) {
        alertQty.disabled = !manageStock.checked;
        if (!manageStock.checked) {
            alertQty.value = 0;
        }
    }
}

/**
 * Toggle Description & IMEI fields
 */
function toggleDescriptionSection() {
    var checkbox = document.getElementById('description_enabled');
    var fields = document.getElementById('descriptionFields');
    var imeiHidden = document.getElementById('imei_or_serial_enabled');

    if (checkbox && fields) {
        if (checkbox.checked) {
            fields.classList.remove('d-none');
            if (imeiHidden) imeiHidden.value = '1';
        } else {
            fields.classList.add('d-none');
            if (imeiHidden) imeiHidden.value = '0';
        }
    }
}

/**
 * Image Live Preview
 */
function previewProductImage(input) {
    var preview = document.getElementById('imagePreview');
    var previewContainer = document.getElementById('imagePreviewContainer');
    var placeholder = document.getElementById('imagePlaceholder');

    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
            placeholder.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

/**
 * Calculate Pricing & Tax Mathematically
 */
function calculatePricing() {
    var taxSelect = document.getElementById('applicable_tax_id');
    var taxTypeSelect = document.getElementById('selling_price_tax_type');
    var retailPriceInput = document.getElementById('retail_price');
    var taxPercentDisplay = document.getElementById('tax_percent_display');
    var taxPercentHidden = document.getElementById('tax_percent');

    var displayFinalPrice = document.getElementById('displayFinalPrice');
    var displayTaxAmount = document.getElementById('displayTaxAmount');
    var displayTaxMode = document.getElementById('displayTaxMode');

    var selectedOption = taxSelect.options[taxSelect.selectedIndex];
    var taxRate = selectedOption ? parseFloat(selectedOption.getAttribute('data-rate')) : 0.0;
    if (isNaN(taxRate) || taxRate <= 0) {
        taxRate = 0.0;
    }

    var taxType = taxTypeSelect ? taxTypeSelect.value.toLowerCase() : 'exclusive';
    var retailPrice = parseFloat(retailPriceInput.value);
    if (isNaN(retailPrice) || retailPrice < 0) {
        retailPrice = 0.0;
    }

    // Update Tax Percent field
    if (taxRate > 0) {
        taxPercentDisplay.value = taxRate.toFixed(2) + '%';
        taxPercentHidden.value = taxRate.toFixed(2);
    } else {
        taxPercentDisplay.value = '--';
        taxPercentHidden.value = '0';
    }

    var taxAmount = 0.0;
    var finalPrice = retailPrice;

    if (taxRate > 0) {
        if (taxType === 'inclusive') {
            // Inclusive formula:
            // Tax Amount = Inclusive Price * Tax Rate / (100 + Tax Rate)
            taxAmount = (retailPrice * taxRate) / (100 + taxRate);
            finalPrice = retailPrice; // Stored price is already inclusive
        } else {
            // Exclusive formula:
            // Tax Amount = Base Price * Tax Rate / 100
            // Final Price = Base Price + Tax Amount
            taxAmount = (retailPrice * taxRate) / 100;
            finalPrice = retailPrice + taxAmount;
        }
    }

    // Display formatted outputs
    if (displayFinalPrice) {
        displayFinalPrice.textContent = 'Rs. ' + finalPrice.toFixed(2);
    }
    if (displayTaxAmount) {
        displayTaxAmount.textContent = 'Rs. ' + taxAmount.toFixed(2);
    }
    if (displayTaxMode) {
        displayTaxMode.textContent = taxType.charAt(0).toUpperCase() + taxType.slice(1);
        displayTaxMode.className = taxType === 'inclusive' ? 'badge bg-info text-dark' : 'badge bg-secondary';
    }
}
</script>
@endsection
