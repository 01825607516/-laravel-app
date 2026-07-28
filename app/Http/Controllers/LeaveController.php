<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    // ১. ইমপ্লয়ি তার নিজের ছুটির আবেদনের পেজ দেখবে
    public function index()
    {
        $leaves = Leave::where('user_id', Auth::id())->latest()->get();
        return view('employee.leaves.index', compact('leaves'));
    }

    // ২. ইমপ্লয়ি ছুটির আবেদন সাবমিট করবে
    public function store(Request $request)
    {
        $request->validate([
            'leave_type' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
        ]);

        Leave::create([
            'user_id' => Auth::id(),
            'leave_type' => $request->leave_type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Leave request submitted successfully!');
    }

    // ৩. অ্যাডমিন সব পেন্ডিং ছুটির আবেদন দেখবে
    public function adminIndex()
    {
        $leaves = Leave::with('user.department')->latest()->get();
        return view('admin.leaves.index', compact('leaves'));
    }

    // ৪. অ্যাডমিন ছুটি Approve বা Reject করবে
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Approved,Rejected',
        ]);

        $leave = Leave::findOrFail($id);
        $leave->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Leave status updated to ' . $request->status);
    }
}