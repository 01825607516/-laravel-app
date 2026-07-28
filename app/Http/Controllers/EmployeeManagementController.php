<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeManagementController extends Controller
{
    // ১. সব ইমপ্লয়ির তালিকা দেখা (Employee List)
    public function index()
    {
        // রোল যদি 'employee' বা সাধারণ ইউজার হয় (অ্যাডমিন বাদে সবাইকে দেখাবে)
        $employees = User::where('role', '!=', 'admin')->latest()->get();
        return view('admin.employees.index', compact('employees'));
    }

    // ২. নতুন ইমপ্লয়ি যোগ করার পেজ (Add Employee Form)
    public function create()
    {
        return view('admin.employees.create');
    }

    // ৩. নতুন ইমপ্লয়ি ডাটাবেজে সেভ করা
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'designation' => 'required|string',
            'department' => 'required|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'employee', // ডিফল্ট রোল ইমপ্লয়ি
            'designation' => $request->designation,
            'department' => $request->department,
        ]);

        return redirect()->route('admin.employees.index')->with('success', 'Employee added successfully! 🎉');
    }
}