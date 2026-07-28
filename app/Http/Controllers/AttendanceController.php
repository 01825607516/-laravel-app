<?php
namespace App\Http\Controllers;

use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    // ১. ইমপ্লয়ি ড্যাশবোর্ডে চেক-ইন করানোর মেথড
    public function checkIn(Request $request)
    {
        $userId = Auth::id();
        $today = Carbon::today()->toDateString();
        $now = Carbon::now()->toTimeString();

        $attendance = Attendance::where('user_id', $userId)->where('date', $today)->first();

        if ($attendance) {
            return redirect()->back()->with('error', 'You have already checked in for today!');
        }

        // অফিস টাইম সকাল ৯:১৫ এর পরে হলে তাকে 'Late' হিসেবে কাউন্ট করব
        $status = Carbon::now()->format('H:i') > '09:15' ? 'Late' : 'Present';

        Attendance::create([
            'user_id' => $userId,
            'date' => $today,
            'check_in' => $now,
            'status' => $status,
        ]);

        return redirect()->back()->with('success', 'Checked in successfully at ' . Carbon::now()->format('h:i A'));
    }

    // ২. ইমপ্লয়ি ড্যাশবোর্ডে চেক-আউট করানোর মেথড
    public function checkOut(Request $request)
    {
        $userId = Auth::id();
        $today = Carbon::today()->toDateString();
        $now = Carbon::now()->toTimeString();

        $attendance = Attendance::where('user_id', $userId)->where('date', $today)->first();

        if (!$attendance) {
            return redirect()->back()->with('error', 'You need to check in first!');
        }

        if ($attendance->check_out) {
            return redirect()->back()->with('error', 'You have already checked out for today!');
        }

        $attendance->update([
            'check_out' => $now,
        ]);

        return redirect()->back()->with('success', 'Checked out successfully at ' . Carbon::now()->format('h:i A'));
    }

    // ৩. আজকের হাজিরার লিস্ট অ্যাডমিনকে দেখানো
    public function dailyAttendance()
    {
        $today = Carbon::today()->toDateString();
        
        // আজকের দিনের সব হাজিরা তার ইমপ্লয়ি প্রোফাইল (User), ডিপার্টমেন্ট ও ডেজিগনেশন সহ নিয়ে আসা
        $attendances = Attendance::where('date', $today)
            ->with(['user.department', 'user.designation'])
            ->latest()
            ->get();

        return view('admin.attendance.daily', compact('attendances'));
    }
    // মাসিক হাজিরার শিট অ্যাডমিনকে দেখানো
public function monthlyAttendance(Request $request)
{
    // অ্যাডমিন যদি কোনো মাস/বছর সিলেক্ট না করেন, তবে কারেন্ট মাস ও বছর ডিফল্ট হিসেবে সেট হবে
    $month = $request->input('month', Carbon::now()->month);
    $year = $request->input('year', Carbon::now()->year);

    // ঐ মাসের মোট কতদিন আছে তা বের করা (যেমন: ৩১ দিন বা ৩০ দিন)
    $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;

    // সব ইমপ্লয়িদের ডাটা এবং এই নির্দিষ্ট মাস ও বছরের হাজিরা একসাথে নিয়ে আসা
    $employees = \App\Models\User::where('role', 'employee')
        ->with(['attendances' => function ($query) use ($month, $year) {
            $query->whereMonth('date', $month)->whereYear('date', $year);
        }])
        ->latest()
        ->get();

    return view('admin.attendance.monthly', compact('employees', 'daysInMonth', 'month', 'year'));
}
// ৪. ইমপ্লয়ি নিজের হাজিরার ইতিহাস (Attendance History) দেখা
    public function history()
    {
        $userId = Auth::id();

        // লগইন করা ইমপ্লয়ির সমস্ত হাজিরার রেকর্ড লেটেস্ট ডেট অনুযায়ী নিয়ে আসা
        $attendances = Attendance::where('user_id', $userId)
                                 ->orderBy('date', 'desc')
                                 ->paginate(10); // প্রতি পেজে ১০টা করে ডাটা দেখাবে

        return view('employee.attendance.history', compact('attendances'));
    }
}