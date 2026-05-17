<?php

namespace App\Http\Controllers\Admin\HR;

use App\Http\Controllers\Controller;
use App\Models\PayrollRecord;
use App\Models\EmployeeProfile;
use App\Services\HR\PayrollCalculator;
use App\Events\HR\PayrollApproved;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    protected $calculator;

    public function __construct(PayrollCalculator $calculator)
    {
        $this->calculator = $calculator;
    }

    public function index(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $records = PayrollRecord::with(['employee.user', 'employee.department'])
            ->where('period_month', $month)
            ->where('period_year', $year)
            ->get();

        return view('admin.hr.payroll.index', compact('records', 'month', 'year'));
    }

    public function generate(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);
        
        $employees = EmployeeProfile::where('is_active', true)->get();
        $count = 0;

        foreach ($employees as $employee) {
            $data = $this->calculator->calculate($employee, $month, $year);
            $this->calculator->save($data);
            $count++;
        }

        return back()->with('success', "Generated payroll records for {$count} employees.");
    }

    public function show(PayrollRecord $payroll)
    {
        $this->authorize('view', $payroll);
        $payroll->load(['employee.user', 'employee.department', 'approver']);
        return view('admin.hr.payroll.show', compact('payroll'));
    }

    public function approve(PayrollRecord $payroll)
    {
        $this->authorize('approve', $payroll);
        $payroll->update([
            'status'      => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now()
        ]);
        event(new PayrollApproved($payroll));
        return back()->with('success', 'Payroll record approved.');
    }

    public function downloadSlip(PayrollRecord $payroll)
    {
        // For now, just return a simple view. In a real app, use dompdf to generate PDF.
        $payroll->load(['employee.user', 'employee.department']);
        return view('admin.hr.payroll.slip', compact('payroll'));
    }
}
