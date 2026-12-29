<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\StaffRequisition;
use App\Models\User;
use App\Notifications\StaffRequisitionNotification;
use Illuminate\Support\Facades\Notification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffRequisitionController extends Controller
{
    private function me(): Employee
    {
        $employee = Employee::where('user_id', auth()->id())->where('status', 1)->first();
        abort_unless($employee, 403, 'No active employee is linked to your account.');

        return $employee;
    }

    // Employee
    public function mine()
    {
        $requisitions = StaffRequisition::where('employee_id', $this->me()->id)->latest('id')->paginate(20);

        return view('staff_requisitions.mine', compact('requisitions'));
    }

    public function store(Request $request)
    {
        $employee = $this->me();
        $data = $request->validate([
            'subject'       => 'required|string|max:200',
            'purpose'       => 'nullable|string|max:2000',
            'required_date' => 'required|date|after_or_equal:today',
            'priority'      => 'required|in:low,medium,high',
            'items'         => 'required|array|min:1|max:50',
            'items.*.item'  => 'required|string|max:200',
            'items.*.qty'   => 'required|numeric|gt:0|max:1000000',
            'items.*.unit'  => 'nullable|string|max:30',
            'items.*.rate'  => 'nullable|numeric|min:0|max:100000000',
        ]);

        $requisition = DB::transaction(function () use ($data, $employee) {
            $items = collect($data['items'])->values()->map(fn ($i) => [
                'item'   => $i['item'],
                'qty'    => $i['qty'],
                'unit'   => $i['unit'] ?? null,
                'rate'   => $i['rate'] ?? 0,
                'amount' => round($i['qty'] * ($i['rate'] ?? 0), 2),
            ]);
            unset($data['items']);
            $requisition = StaffRequisition::create($data + ['employee_id' => $employee->id, 'total' => $items->sum('amount')]);
            DB::table('staff_requisition_items')->insert($items->map(fn ($i) => $i + ['staff_requisition_id' => $requisition->id])->all());

            return $requisition;
        });

        Notification::send(
            User::whereHas('roles', fn ($q) => $q->whereIn('name', ['administrator', 'developer', 'Admin']))->get(),
            new StaffRequisitionNotification($requisition, 'submitted')
        );

        return redirect()->route('my.requisitions')->with('success', 'Requisition submitted.');
    }

    public function myPdf($id)
    {
        return $this->render(StaffRequisition::where('employee_id', $this->me()->id)->findOrFail($id));
    }

    // Approver
    public function index(Request $request)
    {
        $status = in_array($request->status, ['pending', 'approved', 'rejected']) ? $request->status : 'pending';
        $requisitions = StaffRequisition::with('employee')->where('status', $status)->latest('id')->paginate(20)->withQueryString();

        return view('staff_requisitions.index', compact('requisitions', 'status'));
    }

    public function show($id)
    {
        $r = StaffRequisition::with('employee')->findOrFail($id);

        return view('staff_requisitions.show', ['r' => $r, 'items' => $r->items()]);
    }

    public function pdf($id)
    {
        return $this->render(StaffRequisition::findOrFail($id));
    }

    public function approve($id)
    {
        if (!$this->decide($id, 'approved')) {
            return $this->alreadyDecided($id);
        }

        return redirect()->route('staff_requisitions.show', $id)->with('success', 'Requisition approved. Select items to create a task.');
    }

    public function reject(Request $request, $id)
    {
        $data = $request->validate(['remarks' => 'nullable|string|max:255']);
        if (!$this->decide($id, 'rejected', $data['remarks'] ?? null)) {
            return $this->alreadyDecided($id);
        }

        return back()->with('success', 'Requisition rejected.');
    }

    // pending thaklei shudhu, jate dui bar approve na hoy
    private function decide($id, string $status, ?string $remarks = null): bool
    {
        $changed = (bool) StaffRequisition::whereKey($id)->where('status', 'pending')->update([
            'status' => $status, 'remarks' => $remarks, 'approved_by' => auth()->id(), 'approved_at' => now(),
        ]);

        if ($changed) {
            $requisition = StaffRequisition::find($id);
            User::find($requisition->employee?->user_id)?->notify(new StaffRequisitionNotification($requisition, $status));
        }

        return $changed;
    }

    // header bell
    public function notifications()
    {
        return response()->json(auth()->user()->unreadNotifications()
            ->where('type', StaffRequisitionNotification::class)->latest()->take(10)->get());
    }

    public function readNotification($id)
    {
        auth()->user()->notifications()->findOrFail($id)->markAsRead();

        return response()->json(['success' => true]);
    }

    // double click ba purono tab theke ele error page na, message
    private function alreadyDecided($id)
    {
        $r = StaffRequisition::findOrFail($id);

        return redirect()->route('staff_requisitions.show', $r->id)->withErrors("This requisition is already {$r->status}.");
    }

    private function render(StaffRequisition $requisition)
    {
        $requisition->load('employee.empDepartment', 'employee.empDesignation', 'approver');

        return Pdf::loadView('staff_requisitions.pdf', ['r' => $requisition, 'items' => $requisition->items()])
            ->setPaper('a4')->stream($requisition->number . '.pdf');
    }
}
