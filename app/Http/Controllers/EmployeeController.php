<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Salary;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    // ইমপ্লয়ি ড্যাশবোর্ড মেথড // ইমপ্লয়ি ড্যাশবোর্ড মেথড
    public function dashboard()
    {
        $userId = Auth::id();
        $today = now()->toDateString();

        $todayAttendance = Attendance::where('user_id', $userId)->whereDate('date', $today)->first();

        $approvedLeaves = Leave::where('user_id', $userId)->where('status', 'Approved')->count();
        $remainingLeaves = 15 - $approvedLeaves; 

        $pendingTasksCount = Task::where('user_id', $userId)->where('status', 'Pending')->count();
        $lastSalary = Salary::where('user_id', $userId)->latest()->first();
        $tasks = Task::where('user_id', $userId)->latest()->get();
        
        // 🔥 এই নতুন লাইনটি যোগ করা হলো লগইন করা ইউজারের ছুটির ইতিহাস আনার জন্য
        $myLeaves = Leave::where('user_id', $userId)->latest()->get();
        
        // compact-এর ভেতর 'myLeaves' যুক্ত করে দেওয়া হলো
        return view('employee.dashboard', compact('tasks', 'todayAttendance', 'remainingLeaves', 'pendingTasksCount', 'lastSalary', 'myLeaves'));
    }

    // ১. My Profile পেজ ভিউ
    public function profile()
    {
        $user = Auth::user();
        return view('employee.profile', compact('user'));
    }

    // ২. Settings পেজ ভিউ
    public function settings()
    {
        $user = Auth::user();
        return view('employee.settings', compact('user'));
    }

    // ৩. প্রোফাইল ইনফরমেশন ও পিকচার আপডেট লজিক
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        // প্রোফাইল পিকচার আপলোড হ্যান্ডেল করা
        if ($request->hasFile('profile_image')) {
            // আগের ছবি থাকলে তা ডিলিট করা
            if ($user->profile_image) {
                Storage::delete('public/' . $user->profile_image);
            }

            $imagePath = $request->file('profile_image')->store('profile_images', 'public');
            $user->profile_image = $imagePath; // ডাটাবেজে ছবির পাথ সেভ হবে
        }

        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    // ৪. পাসওয়ার্ড চেঞ্জ করার লজিক
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'Current password does not match!');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->back()->with('success', 'Password changed successfully!');
    }
}