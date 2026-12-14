<x-default-layout>


    <style>
        .dataTables_filter {
            float: right;
        }

        .dataTables_buttons {
            float: left;
        }

        .bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
    </style>

    <div class="col-xl-12 px-5">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('message'))
            <div class="alert alert-{{ session('alert-type') }}">
                {{ session('message') }}
            </div>
        @endif
    </div>

    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h3>Spots List</h3>
            </div>
        </div>
    </div>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <div class="card-title">
                        <div class="d-flex align-items-center position-relative my-1">
                            <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2"
                                        rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                    <path
                                        d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                        fill="currentColor" />
                                </svg>
                            </span>
                            <input type="text" data-kt-ecommerce-order-filter="search"
                                class="form-control form-control-solid w-250px ps-14 p-2"
                                placeholder="Search spot" />
                        </div>
                    </div>
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                        <a href="{{ route('spots.create') }}" class="btn btn-sm btn-primary">Add spot</a>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0">
                        <thead>
                            <tr class="text-start fs-7 text-uppercase gs-0">
                                <th>No</th>
                                <th>Title</th>
                                <th>Area Size</th>
                                <th>Image</th>
                                <th>Facilities</th>
                                <th>Price</th>
                                <th>max_capacity</th>
                                <th>min_capacity</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-700">
                            @forelse($spots as $spot)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $spot->title }}</td>
                                    <td>
                                        {{ $spot->area_size ?? 'N/A' }}
                                    </td>

                                    <td><img src="{{ asset(Storage::url($spot->image)) }}" height="75"
                                            width="120" alt="Not Found" />
                                    </td>
                                    <td>
        @if($spot->facilities->count())
            @foreach($spot->facilities as $facility)
                <span class="badge badge-light-info me-1 mb-1">
                    {{ $facility->facility }}
                </span>
            @endforeach
        @else
            <span class="text-muted">N/A</span>
        @endif
    </td>
                                    <td>{{ $spot->price }}</td>
                                    <td>{{ $spot->max_capacity }}</td>
                                    <td>{{ $spot->min_capacity }}</td>
                                    <td>
                                        <span
                                            class="badge badge-light-{{ $spot->status == 1 ? 'success' : 'secondary' }}">
                                            {{ $spot->status == 1 ? 'Active' : 'Disable' }}
                                        </span>
                                    </td>


                                    {{-- <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('about_us.edit', $spot->id) }}"
                                                class="btn btn-sm btn-info p-2">
                                                <i class="fa fa-pencil-alt"></i>
                                            </a>
                                            <a href="{{ route('about_us.show', $spot->id) }}"
                                                class="btn btn-sm btn-primary p-2">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <form onclick="return confirm('Are you sure?')" class="d-inline"
                                                action="{{ route('about_us.destroy', $spot->id) }}" method="POST">
                                                @csrf
                                                @method('delete')
                                                <button class="btn btn-sm btn-danger p-2">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td> --}}

                                    <td class="text-end">
                                        <div class="btn-group" role="group">
                                            {{-- Edit Button --}}
                                            <a href="{{ route('spots.edit', $spot->id) }}"
                                                class="btn btn-icon btn-sm btn-light-success" data-bs-toggle="tooltip"
                                                title="Edit">
                                                <i class="bi bi-pencil-square fs-5"></i>
                                            </a>

                                            {{-- View Button --}}
                                            <a href="{{ route('spots.show', $spot->id) }}"
                                                class="btn btn-icon btn-sm btn-light-primary" data-bs-toggle="tooltip"
                                                title="View">
                                                <i class="bi bi-eye fs-5"></i>
                                            </a>

                                            {{-- Delete Button --}}
                                            <form action="{{ route('spots.destroy', $spot->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-icon btn-sm btn-light-danger"
                                                    data-bs-toggle="tooltip" title="Delete">
                                                    <i class="bi bi-trash3 fs-5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>


                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">{{ __('Data Empty') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>




</x-default-layout>
