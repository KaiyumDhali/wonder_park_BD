<x-default-layout>
<div class="card my-5"><div class="card-body table-responsive">
    <h3>Employee Login</h3>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <table class="table table-row-bordered">
    <tr><th>Employee</th><th>Login</th></tr>
    @foreach ($employees as $emp)
    <tr><td>{{ $emp->employee_name }} ({{ $emp->employee_code }})</td><td>
        @if ($emp->user_id && $users->has($emp->user_id))
            <form method="POST" action="{{ route('employee_logins.destroy', $emp->id) }}">@csrf @method('DELETE')
                {{ $users[$emp->user_id]->email }} <button class="btn btn-sm btn-light-danger ms-3">Unlink</button></form>
        @else
            <form method="POST" action="{{ route('employee_logins.store', $emp->id) }}" class="d-flex flex-wrap gap-2">@csrf
                <input type="email" name="email" placeholder="New email" class="form-control form-control-sm w-auto">
                <input type="password" name="password" placeholder="Password (min 8)" autocomplete="new-password" class="form-control form-control-sm w-auto">
                <select name="user_id" class="form-select form-select-sm w-auto"><option value="">or existing user</option>
                    @foreach ($freeUsers as $u)<option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>@endforeach</select>
                <button class="btn btn-sm btn-primary">Link</button></form>
        @endif
    </td></tr>
    @endforeach
    </table>
</div></div>
</x-default-layout>
