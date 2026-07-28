<?php

namespace App\Http\Controllers;

use App\Models\Salary;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalaryController extends Controller
{
    // ১. অ্যাডমিন সব স্যালারি লিস্ট দেখবে
    public function adminIndex()
    {
        $salaries = Salary::with('user')->latest()->get();
        $employees = User::where('role', 'employee')->get(); // ফর্মের ড্রপডাউনের জন্য
        return view('admin.salaries.index', compact('salaries', 'employees'));
    }

    // ২. অ্যাডমিন নতুন স্যালারি জেনারেট/স্টোর করবে
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'month' => 'required|string',
            'basic_salary' => 'required|numeric|min:0',
            'allowance' => 'nullable|numeric|min:0',
            'deduction' => 'nullable|numeric|min:0',
        ]);

        $basic = $request->basic_salary;
        $allowance = $request->allowance ?? 0;
        $deduction = $request->deduction ?? 0;
        
        // নেট স্যালারি হিসাব (Basic + Allowance - Deduction)
        $net_salary = $basic + $allowance - $deduction;

        Salary::create([
            'user_id' => $request->user_id,
            'month' => $request->month,
            'basic_salary' => $basic,
            'allowance' => $allowance,
            'deduction' => $deduction,
            'net_salary' => $net_salary,
            'status' => 'Paid',
        ]);

        return redirect()->back()->with('success', 'Salary generated and paid successfully!');
    }

    // ৩. ইমপ্লয়ি নিজের পে-স্লিপ লিস্ট দেখবে
    public function employeeIndex()
    {
        $salaries = Salary::where('user_id', Auth::id())->latest()->get();
        return view('employee.salaries.index', compact('salaries'));
    }

    // ৫. অ্যাডমিন সব ইমপ্লয়ির পে-স্লিপের আলাদা আর্কাইভ দেখবে (🧾 Payslip)
    public function adminPayslips()
    {
        $salaries = Salary::with('user')->latest()->get();
        return view('admin.salaries.payslips_archive', compact('salaries'));
    }

    // ৪. সিঙ্গেল পে-স্লিপ ভিউ (প্রিন্ট করার জন্য)
    public function payslip($id)
    {
        // নিশ্চিত করা যেন অন্য ইমপ্লয়ি কারও পে-স্লিপ দেখতে না পারে (অ্যাডমিন বা নিজের হতে হবে)
        $salary = Salary::with('user')->findOrFail($id);
        
        if (Auth::user()->role !== 'admin' && $salary->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.salaries.payslip', compact('salary'));
    }
}