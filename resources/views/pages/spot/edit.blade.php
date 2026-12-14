<x-default-layout>
    <div class="col-xl-12 px-5">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h3>Edit Spots</h3>
            </div>
            <div class="d-flex align-items-center gap-2 gap-lg-3">
                <a href="{{ route('spots.index') }}" class="btn btn-sm btn-light-primary">
                    <i class="ki-duotone ki-arrow-left fs-2"></i>Go Back
                </a>
            </div>
        </div>
    </div>
    <!--end::Toolbar-->

    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
                <div class="card-header pt-6">
                    <h3 class="card-title">Update Spot Details</h3>
                </div>

                <div class="card-body py-5">
                    <form action="{{ route('spots.update', $spots->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- ================= BASIC INFO ================= --}}
                        <div class="row g-6 mb-6">
                            <div class="col-md-6">
                                <label for="title" class="form-label required">Title</label>
                                <input type="text" class="form-control form-control-solid" id="title" name="title"
                                    value="{{ old('title', $spots->title) }}" placeholder="Enter spot title" />
                            </div>

                            <div class="col-md-2">
                                <label for="area_size" class="form-label required">Area Size</label>
                                <input type="text" class="form-control form-control-solid" id="area_size"
                                    name="area_size" value="{{ old('area_size', $spots->area_size) }}"
                                    placeholder="e.g. 2000 sqft" />
                            </div>

                            <div class="col-md-2">
                                <label for="max_capacity" class="form-label required">Max Capacity</label>
                                <input type="text" class="form-control form-control-solid" id="max_capacity"
                                    name="max_capacity" value="{{ old('max_capacity', $spots->max_capacity) }}"
                                    placeholder="e.g. 200" />
                            </div>

                            <div class="col-md-2">
                                <label for="min_capacity" class="form-label required">Min Capacity</label>
                                <input type="text" class="form-control form-control-solid" id="min_capacity"
                                    name="min_capacity" value="{{ old('min_capacity', $spots->min_capacity) }}"
                                    placeholder="e.g. 20" />
                            </div>
                        </div>

                        {{-- ================= PRICING & ORDER ================= --}}
                        <div class="row g-6 mb-6">
                            <div class="col-md-3">
                                <label for="price" class="form-label required">Base Price</label>
                                <div class="input-group">
                                    <span class="input-group-text">৳</span>
                                    <input type="text" class="form-control form-control-solid" id="price"
                                        name="price" value="{{ old('price', $spots->price) }}" />
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="regular_price" class="form-label required">Regular Price</label>
                                <div class="input-group">
                                    <span class="input-group-text">৳</span>
                                    <input type="text" class="form-control form-control-solid" id="regular_price"
                                        name="regular_price" value="{{ old('regular_price', $spots->regular_price) }}" />
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="spot_order" class="form-label required">Display Order</label>
                                <input type="number" class="form-control form-control-solid" id="spot_order"
                                    name="spot_order" value="{{ old('spot_order', $spots->spot_order) }}"
                                    placeholder="Example: 1, 2, 3" />
                            </div>

                            <div class="col-md-3">
                                <label for="status" class="form-label required">Status</label>
                                <select class="form-select form-select-solid" id="status" name="status">
                                    <option disabled>Select Status</option>
                                    <option value="1" {{ $spots->status == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $spots->status == 0 ? 'selected' : '' }}>Disable</option>
                                </select>
                            </div>
                        </div>

                        {{-- ================= DESCRIPTION & FACILITIES ================= --}}
                        <div class="row g-6 mb-6">
                            <div class="col-md-7">
                                <label for="description" class="form-label required">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="6">{{ old('description', $spots->description) }}</textarea>
                            </div>

                            <div class="col-md-5">
                                <label class="form-label">Facilities</label>

                                <div id="facility-wrapper" class="mb-2">
                                    @forelse($spots->facilities as $facility)
                                        <div class="d-flex align-items-center mb-2">
                                            <input type="text" name="facilities[]" class="form-control me-2"
                                                value="{{ $facility->facility }}" placeholder="Facility">
                                            <button type="button"
                                                class="btn btn-icon btn-sm btn-light-danger remove-facility">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    @empty
                                        <div class="d-flex align-items-center mb-2">
                                            <input type="text" name="facilities[]" class="form-control me-2"
                                                placeholder="Facility">
                                            <button type="button"
                                                class="btn btn-icon btn-sm btn-light-danger remove-facility">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    @endforelse
                                </div>

                                <button type="button" class="btn btn-sm btn-light-primary" id="add-facility">
                                    <i class="fa fa-plus"></i> Add Facility
                                </button>
                            </div>
                        </div>

                        {{-- ================= IMAGES ================= --}}
                        <div class="separator my-8"></div>

                        <div class="row g-6 mb-6">
                            <div class="col-md-6">
                                <label for="image" class="form-label">Spot Thumbnail Image <span class="text-muted fs-7">(1920px × 1080px)</span></label>
                                <input type="file" class="form-control form-control-solid" id="image" name="image" />

                                @if ($spots->image)
                                    <div class="d-flex align-items-center gap-3 mt-3 p-2 border rounded">
                                        <img src="{{ asset(Storage::url($spots->image)) }}"
                                            class="rounded"
                                            style="height:75px; width:75px; object-fit:cover;"
                                            alt="Spot Image" />

                                        <a class="btn btn-sm btn-icon btn-light-danger"
                                            onclick="return confirm('Are you sure you want to delete ?')"
                                            href="{{ route('spot.image_destroy', $spots->id) }}">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="spot_gallery_image" class="form-label">Spot Gallery Images <span class="text-muted fs-7">(1920px × 1080px)</span></label>
                                <input type="file" class="form-control form-control-solid" id="spot_gallery_image"
                                    name="spot_gallery_image[]" multiple accept="image/png, image/jpeg, image/jpg" />

                                @if (isset($spots) && $spots->spot_detail && $spots->spot_detail->count())
                                    <div class="d-flex flex-wrap gap-3 mt-3">
                                        @foreach ($spots->spot_detail as $image)
                                            <div class="position-relative p-2 border rounded">
                                                <img src="{{ asset(Storage::url($image->image_path)) }}"
                                                    class="rounded"
                                                    style="width:100px; height:75px; object-fit:cover;"
                                                    alt="Gallery Image">

                                                <a class="btn btn-icon btn-sm btn-light-danger position-absolute top-0 end-0 m-1"
                                                    onclick="return confirm('Are you sure you want to delete ?')"
                                                    href="{{ route('spot_gallery_image_destroy', $image->id) }}"
                                                    style="transform: translate(30%, -30%);">
                                                    <i class="fa fa-trash fs-8"></i>
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- ================= ACTIONS ================= --}}
                        <div class="separator my-8"></div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('spots.index') }}" id="kt_ecommerce_add_product_cancel"
                                class="btn btn-sm btn-light me-3">Cancel</a>

                            <button type="submit" id="kt_ecommerce_add_category_submit" class="btn btn-sm btn-primary">
                                <span class="indicator-label">Save Changes</span>
                                <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--end::Content-->
</x-default-layout>

<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
<script>
    CKEDITOR.replace('description', {
        allowedContent: true // Allow all HTML
    });

    document.getElementById('add-facility').addEventListener('click', function () {
        let wrapper = document.getElementById('facility-wrapper');

        let div = document.createElement('div');
        div.classList.add('d-flex', 'align-items-center', 'mb-2');

        div.innerHTML = `
            <input type="text" name="facilities[]" class="form-control me-2" placeholder="Facility">
            <button type="button" class="btn btn-icon btn-sm btn-light-danger remove-facility">
                <i class="fa fa-trash"></i>
            </button>
        `;

        wrapper.appendChild(div);
    });

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-facility');
        if (btn) {
            btn.closest('div').remove();
        }
    });
</script>