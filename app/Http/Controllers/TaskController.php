<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // ১. শুধু টাস্কের লিস্ট দেখানোর জন্য (📝 Task List)
    public function adminIndex()
    {
        $tasks = Task::with('user')->latest()->get();
        return view('admin.tasks.index', compact('tasks'));
    }

    // ২. শুধু নতুন টাস্ক অ্যাসাইন করার ফর্ম দেখানোর জন্য (🎯 Assign Task)
    public function create()
    {
        $employees = User::where('role', 'employee')->get();
        return view('admin.tasks.create', compact('employees'));
    }

    // ৩. টাস্ক ডাটাবেজে সেভ করার জন্য
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
        ]);

        Task::create($request->all());

        // এবার টাস্ক অ্যাসাইন হওয়ার পর সরাসরি টাস্ক লিস্ট পেজে রিডাইরেক্ট করে দেবে
        return redirect()->route('admin.tasks.index')->with('success', 'Task assigned successfully!');
    }

    // ৪. ইমপ্লয়ি স্ট্যাটাস আপডেট
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,In Progress,Completed',
        ]);

        $task = Task::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $task->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Task status updated!');
    }
}