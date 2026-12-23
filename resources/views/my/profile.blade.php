@section('title', 'My Profile')
<x-default-layout>
    @include('my._alerts')
    <div class="card card-flush mb-5">
        <div class="card-body d-flex flex-wrap align-items-center gap-6 p-7 pb-0">
            <div class="symbol symbol-100px symbol-circle">
                @if ($employee->photo)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($employee->photo) }}" alt="Photo" style="object-fit: cover">
                @else
                    <div class="symbol-label fs-1 fw-bold bg-light-primary text-primary">{{ mb_substr($employee->employee_name, 0, 1) }}</div>
                @endif
            </div>
            <div>
                <h2 class="fw-bold mb-2">{{ $employee->employee_name }}</h2>
                <div class="d-flex flex-wrap gap-5 text-muted fw-semibold">
                    <span><i class="bi bi-person-badge me-1"></i>{{ $employee->employee_code }}</span>
                    <span><i class="bi bi-briefcase me-1"></i>{{ $employee->empDesignation?->designation_name ?? '-' }}</span>
                    <span><i class="bi bi-diagram-3 me-1"></i>{{ $employee->empDepartment?->department_name ?? '-' }}</span>
                    <span><i class="bi bi-telephone me-1"></i>{{ $employee->mobile ?? '-' }}</span>
                </div>
            </div>
        </div>
        <div class="card-body pt-5 pb-0">
            <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold">
                <li class="nav-item"><a class="nav-link text-active-primary active" data-bs-toggle="tab" href="#tab_overview">Overview</a></li>
                <li class="nav-item"><a class="nav-link text-active-primary" data-bs-toggle="tab" href="#tab_edit">Edit Profile</a></li>
                <li class="nav-item"><a class="nav-link text-active-primary" data-bs-toggle="tab" href="#tab_password">Password</a></li>
            </ul>
        </div>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="tab_overview">
            <div class="row g-5">
                @foreach ([
                    'Personal information' => ['Date of birth' => $employee->dob, 'Gender' => $employee->gender, 'Blood group' => $employee->blood_group, 'NID' => $employee->nid, "Father's name" => $employee->father_name, "Mother's name" => $employee->mother_name, 'Present address' => $employee->present_address, 'Permanent address' => $employee->permanent_address],
                    'Job information' => ['Branch' => $employee->empBranch?->branch_name, 'Department' => $employee->empDepartment?->department_name, 'Designation' => $employee->empDesignation?->designation_name, 'Joining date' => $posting?->joining_date, 'Gross salary' => $posting?->gross_salary, 'Bank account' => $posting?->ac_number, 'Emergency contact' => $employee->emergency_contact_person, 'Emergency number' => $employee->emergency_contact_number],
                ] as $title => $fields)
                    <div class="col-xl-6">
                        <div class="card card-flush h-100">
                            <div class="card-header"><h3 class="card-title fw-bold">{{ $title }}</h3></div>
                            <div class="card-body pt-0">
                                @foreach ($fields as $label => $value)
                                    <div class="d-flex justify-content-between gap-4 border-bottom border-gray-200 py-3"><span class="text-muted">{{ $label }}</span><span class="fw-semibold text-end">{{ $value ?: '-' }}</span></div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="tab-pane fade" id="tab_edit">
            <form method="POST" action="{{ route('my.profile.update') }}" enctype="multipart/form-data" class="card card-flush">
                @csrf
                <div class="card-header"><h3 class="card-title fw-bold">Edit profile</h3></div>
                <div class="card-body pt-0">
                    <div class="row g-5">
                        @foreach (['mobile' => 'Mobile', 'mobile_two' => 'Alternate mobile', 'present_address' => 'Present address', 'permanent_address' => 'Permanent address', 'emergency_contact_person' => 'Emergency contact person', 'emergency_contact_number' => 'Emergency contact number'] as $name => $label)
                            <div class="col-md-6"><label class="form-label fw-semibold">{{ $label }}</label><input class="form-control form-control-solid" name="{{ $name }}" value="{{ old($name, $employee->$name) }}"></div>
                        @endforeach
                        <div class="col-md-6"><label class="form-label fw-semibold">Photo (JPG/PNG, max 2 MB)</label><input type="file" class="form-control form-control-solid" name="photo" accept="image/png,image/jpeg"></div>
                    </div>
                    <div class="text-muted fs-7 mt-5">To change name, date of birth, NID or bank account, please contact HR.</div>
                </div>
                <div class="card-footer d-flex justify-content-end"><button class="btn btn-primary">Save changes</button></div>
            </form>
        </div>

        <div class="tab-pane fade" id="tab_password">
            <form method="POST" action="{{ route('my.password') }}" class="card card-flush">
                @csrf
                <div class="card-header"><h3 class="card-title fw-bold">Change password</h3></div>
                <div class="card-body pt-0">
                    <div class="row g-5">
                        @foreach (['current_password' => 'Current password', 'password' => 'New password (min 8)', 'password_confirmation' => 'Confirm new password'] as $name => $label)
                            <div class="col-md-4"><label class="form-label fw-semibold">{{ $label }}</label><input type="password" class="form-control form-control-solid" name="{{ $name }}" required></div>
                        @endforeach
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end"><button class="btn btn-primary">Update password</button></div>
            </form>
        </div>
    </div>
</x-default-layout>
