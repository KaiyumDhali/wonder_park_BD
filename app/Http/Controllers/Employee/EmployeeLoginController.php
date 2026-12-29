<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class EmployeeLoginController extends Controller
{
    public function index()
    {
        $employees = Employee::where('status', 1)->orderBy('employee_name')->get(['id', 'employee_code', 'employee_name', 'user_id']);
        $users = User::orderBy('name')->get(['id', 'name', 'email'])->keyBy('id');
        $freeUsers = $users->except($employees->pluck('user_id')->filter()->all());
        // resigned employee-r sathe link thaka user-o free na
        $freeUsers = $freeUsers->except(Employee::whereNotNull('user_id')->pluck('user_id')->all());

        return view('my.logins', compact('employees', 'users', 'freeUsers'));
    }

    public function store(Request $request, Employee $employee)
    {
        if ($employee->user_id && User::whereKey($employee->user_id)->exists()) {
            return back()->withErrors('This employee already has a login linked.');
        }

        $data = $request->validate([
            'user_id'  => 'nullable|integer|exists:users,id|unique:employees,user_id',
            'email'    => 'required_without:user_id|nullable|email|max:191|unique:users,email',
            'password' => 'required_without:user_id|nullable|string|min:8',
        ]);

        DB::transaction(function () use ($data, $employee) {
            Role::findOrCreate('employee', 'web');

            if (!empty($data['user_id'])) {
                $user = User::findOrFail($data['user_id']);
            } else {
                $user = User::create([
                    'name'     => $employee->employee_name,
                    'email'    => $data['email'],
                    'password' => Hash::make($data['password']),
                ]);
            }

            // Age theke onno role thakle (HR, admin) sheta thakbe, employee role jog hobe na
            if ($user->roles()->count() === 0) {
                $user->assignRole('employee');
            }

            $employee->update(['user_id' => $user->id]);
        });

        return back()->with('success', 'Login linked: ' . $employee->employee_name);
    }

    public function destroy(Employee $employee)
    {
        $employee->update(['user_id' => null]);

        return back()->with('success', 'Login unlinked: ' . $employee->employee_name);
    }
}
