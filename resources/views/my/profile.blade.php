@extends('my.layout')
@section('title', 'My Profile')
@section('content')
@if ($employee->photo)<img src="{{ \Illuminate\Support\Facades\Storage::url($employee->photo) }}" alt="Photo" width="100" class="rounded mb-3">@endif
<table class="table table-sm">
@foreach ([
    'Name' => $employee->employee_name, 'Code' => $employee->employee_code, 'Date of birth' => $employee->dob, 'NID' => $employee->nid,
    'Branch' => $employee->empBranch?->branch_name, 'Department' => $employee->empDepartment?->department_name,
    'Designation' => $employee->empDesignation?->designation_name, 'Joining date' => $posting?->joining_date,
    'Gross salary' => $posting?->gross_salary, 'Bank account' => $posting?->ac_number,
] as $label => $value)
    <tr><th>{{ $label }}</th><td>{{ $value ?? '-' }}</td></tr>
@endforeach
</table>
<form method="POST" action="{{ route('my.profile.update') }}" enctype="multipart/form-data" class="row g-3 mb-8">
    @csrf
    @foreach (['mobile' => 'Mobile', 'mobile_two' => 'Mobile 2', 'present_address' => 'Present address', 'permanent_address' => 'Permanent address', 'emergency_contact_person' => 'Emergency contact', 'emergency_contact_number' => 'Emergency number'] as $name => $label)
        <div class="col-md-6"><label class="form-label">{{ $label }}</label><input class="form-control" name="{{ $name }}" value="{{ old($name, $employee->$name) }}"></div>
    @endforeach
    <div class="col-md-6"><label class="form-label">Photo</label><input type="file" class="form-control" name="photo" accept="image/*"></div>
    <div class="col-12"><button class="btn btn-primary">Save</button></div>
</form>
<h5>Change password</h5>
<form method="POST" action="{{ route('my.password') }}" class="row g-3">
    @csrf
    <div class="col-md-4"><input type="password" class="form-control" name="current_password" placeholder="Current password" required></div>
    <div class="col-md-4"><input type="password" class="form-control" name="password" placeholder="New password" required></div>
    <div class="col-md-4"><input type="password" class="form-control" name="password_confirmation" placeholder="Confirm password" required></div>
    <div class="col-12"><button class="btn btn-light-primary">Change</button></div>
</form>
@endsection
