 <x-app-layout>
    <!-- ৩D মোশন ও প্রিমিয়াম ডিজাইনের জন্য প্রয়োজনীয় মেটা/ফন্ট কিট -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ৩D ডার্ক মোড ভাইব গ্লোবাল স্টাইল ওভাররাইড */
        .glass-panel {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.07);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4), inset 0 1px 1px rgba(255, 255, 255, 0.1);
        }
        .card-tilt3d {
            transform-style: preserve-3d;
            perspective: 1000px;
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s, box-shadow 0.3s;
        }
        .card-tilt3d:hover {
            border-color: rgba(6, 182, 212, 0.4);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5), 0 0 30px rgba(6, 182, 212, 0.15);
        }
        .text-neon-grad {
            background: linear-gradient(90deg, #06B6D4, #0EA5E9, #6366F1, #06B6D4);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: textGlowFlow 4s linear infinite;
        }
        @keyframes textGlowFlow {
            0% { background-position: 0% center; }
            100% { background-position: 200% center; }
        }
        .btn-shine-effect {
            position: relative; overflow: hidden;
        }
        .btn-shine-effect::before {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
            transform: skewX(-20deg);
        }
        .btn-shine-effect:hover::before { left: 200%; transition: left 0.6s ease-in-out; }
    </style>

    <!-- ড্যাশবোর্ড হেডার স্লট ও টেক্সট মডিফিকেশন -->
    <x-slot name="header">
        <h2 class="font-extrabold text-xl text-white tracking-tight leading-tight">
            {{ __('Employee Dashboard') }}
        </h2>
    </x-slot>

    <!-- মেইন ডার্ক কন্টেইনার রেপ -->
    <div class="py-12 bg-[#030611] min-h-screen text-slate-300 relative overflow-hidden">
        <!-- অ্যাম্বিয়েন্ট ব্যাকগ্রাউন্ড গ্লো ইফেক্টস -->
        <div class="absolute top-[-10%] left-[-10%] w-[50vw] h-[50vw] rounded-full bg-cyan-500/5 blur-[120px] pointer-events-none z-0"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[50vw] h-[50vw] rounded-full bg-indigo-500/5 blur-[120px] pointer-events-none z-0"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8 relative z-10 font-['Plus_Jakarta_Sans']">
            
            <!-- সেশন স্ট্যাটাস এলার্টস (লজিক অক্ষত) -->
            @if(session('success'))
                <div class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 p-4 rounded-xl text-sm shadow-lg backdrop-blur-md">
                    🎉 {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-500/10 text-red-400 border border-red-500/20 p-4 rounded-xl text-sm shadow-lg backdrop-blur-md">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <!-- ওয়েলকাম ব্যানার (হাইপার গ্লাস প্যানেল) -->
            <div class="glass-panel p-8 rounded-2xl flex flex-col md:flex-row justify-between items-center gap-4 transition-all duration-300 hover:border-white/10">
                <div class="text-center md:text-left">
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        Welcome Back, <span class="text-neon-grad">{{ Auth::user()->name }}</span>! 👋
                    </h3>
                    <p class="text-slate-400 text-sm mt-1.5">Here is an overview of your workspace for today.</p>
                </div>
                <div>
                    <a href="{{ route('employee.salaries.index') }}" class="btn-shine-effect bg-gradient-to-r from-cyan-500 to-blue-600 text-white px-5 py-3 rounded-xl text-sm font-bold shadow-md hover:shadow-[0_0_20px_rgba(6,182,212,0.4)] transition-all duration-300 inline-flex items-center">
                        <span class="mr-2">🧾</span> View My Payslips
                    </a>
                </div>
            </div>

            <!-- ৪ কলাম ইনফো গ্রিড (৩D টিল্টカード রেপ) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <!-- এটেনডেন্স স্ট্যাটাসカード -->
                <div class="glass-panel card-tilt3d p-6 rounded-2xl border border-white/5 text-center md:text-left" data-tilt>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Today's Attendance</p>
                    <div class="mt-3">
                        @if(!$todayAttendance)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-500/10 text-red-400 border border-red-500/20">Not Checked In</span>
                        @elseif($todayAttendance && !$todayAttendance->check_out)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-500/10 text-blue-400 border border-blue-500/20">Active / Checked In</span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Completed</span>
                        @endif
                    </div>
                </div>

                <!-- লিভসカード -->
                <div class="glass-panel card-tilt3d p-6 rounded-2xl border border-white/5 text-center md:text-left" data-tilt>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Remaining Leaves</p>
                    <h3 class="text-3xl font-extrabold text-white mt-2 tracking-tight">{{ $remainingLeaves }} <span class="text-sm font-normal text-slate-400">Days</span></h3>
                </div>

                <!-- টাস্ক কাউন্টカード -->
                <div class="glass-panel card-tilt3d p-6 rounded-2xl border border-white/5 text-center md:text-left" data-tilt>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pending Tasks</p>
                    <h3 class="text-3xl font-extrabold text-amber-400 mt-2 tracking-tight">{{ $pendingTasksCount }} <span class="text-sm font-normal text-slate-400">Tasks</span></h3>
                </div>

                <!-- স্যালারি স্ট্যাটাসカード -->
                <div class="glass-panel card-tilt3d p-6 rounded-2xl border border-white/5 text-center md:text-left" data-tilt>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Last Salary</p>
                    <div class="mt-3">
                        @if($lastSalary && $lastSalary->status === 'Paid')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Paid</span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">Pending / Unpaid</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- মিডিয়াম গ্রিড কন্টেন্ট (এটেনডেন্স + লিভ ফর্ম) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- কুইক এটেনডেন্স অ্যাকশন কার্ড -->
                <div class="glass-panel p-6 rounded-2xl border border-white/5 flex flex-col justify-between">
                    <div>
                        <h4 class="text-base font-bold text-white uppercase tracking-wider mb-2 flex items-center">
                            <i class="fa-regular fa-clock text-cyan-400 mr-2"></i> Quick Attendance
                        </h4>
                        <p class="text-xs text-slate-400 mb-6">Make sure to check in when you start working.</p>
                    </div>
                    <div class="flex space-x-4">
                        @if(!$todayAttendance)
                            <form action="{{ route('attendance.checkin') }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="btn-shine-effect w-full bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold py-3.5 rounded-xl shadow-md text-sm transition-all duration-300">
                                    Check In ⏱️
                                </button>
                            </form>
                            <button class="flex-1 bg-white/5 text-slate-600 font-bold py-3.5 rounded-xl text-sm border border-white/5 cursor-not-allowed" disabled>
                                Check Out 🚪
                            </button>
                        @elseif($todayAttendance && !$todayAttendance->check_out)
                            <button class="flex-1 bg-cyan-500/10 text-cyan-400 border border-cyan-500/20 font-bold py-3.5 rounded-xl text-sm cursor-not-allowed" disabled>
                                Checked In ✔️
                            </button>
                            <form action="{{ route('attendance.checkout') }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full bg-gradient-to-r from-red-500 to-rose-600 text-white font-bold py-3.5 rounded-xl shadow-md text-sm hover:shadow-[0_0_20px_rgba(239,68,68,0.3)] transition-all duration-300">
                                    Check Out 🚪
                                </button>
                            </form>
                        @else
                            <button class="w-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-bold py-3.5 rounded-xl text-sm cursor-not-allowed" disabled>
                                Today's Shift Completed 🎉
                            </button>
                        @endif
                    </div>
                </div>

                <!-- লিভ আবেদন ফর্ম কার্ড -->
                <div class="glass-panel p-6 rounded-2xl border border-white/5 md:col-span-2 text-left">
                    <h3 class="text-base font-bold text-white uppercase tracking-wider mb-4 flex items-center">
                        <i class="fa-solid fa-umbrella-beach text-indigo-400 mr-2"></i> Apply for Leave
                    </h3>
                    
                    <form action="{{ route('employee.leaves.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Leave Type</label>
                            <select name="leave_type" required class="w-full bg-white/5 border border-white/10 rounded-xl px-3 py-2.5 text-white focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 text-sm transition-all">
                                <option value="Sick Leave" class="bg-[#0b0f19]">Sick Leave 🤒</option>
                                <option value="Casual Leave" class="bg-[#0b0f19]">Casual Leave 🎉</option>
                                <option value="Maternity Leave" class="bg-[#0b0f19]">Maternity Leave 👶</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Start Date</label>
                            <input type="date" name="start_date" required class="w-full bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-white focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 text-sm transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">End Date</label>
                            <input type="date" name="end_date" required class="w-full bg-white/5 border border-white/10 rounded-xl px-3 py-2 text-white focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 text-sm transition-all">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Reason</label>
                            <textarea name="reason" rows="2" placeholder="Write down the reason for leave..." class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-slate-600 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 text-sm resize-none transition-all"></textarea>
                        </div>
                        <div class="sm:col-span-3 text-right mt-2">
                            <button type="submit" class="shine-btn bg-slate-800 border border-white/10 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-700 hover:border-cyan-500/30 transition-all duration-300">Submit Request</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ছুটির স্ট্যাটাস ও ট্র্যাকিং গ্লাস টেবিল প্যানেল (নতুন যুক্ত করা হলো) -->
            <div class="glass-panel p-6 rounded-2xl border border-white/5 text-left">
                <h3 class="text-base font-bold text-white uppercase tracking-wider mb-6 flex items-center">
                    <i class="fa-solid fa-calendar-check text-cyan-400 mr-2"></i> My Leave History & Status
                </h3>

                <div class="overflow-x-auto rounded-xl border border-white/5">
                    <table class="min-w-full divide-y divide-white/5 bg-white/1">
                        <thead class="bg-white/2">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Leave Type</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Duration</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Reason</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 text-sm text-slate-300">
                            @forelse($myLeaves as $leave)
                                <tr class="hover:bg-white/2 transition-colors duration-200">
                                    <td class="px-6 py-4 font-bold text-white">
                                        {{ $leave->leave_type }}
                                    </td>
                                    <td class="px-6 py-4 text-xs text-slate-400 font-mono">
                                        {{ \Carbon\Carbon::parse($leave->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($leave->end_date)->format('d M, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-xs text-slate-400 max-w-xs truncate">
                                        {{ $leave->reason ?? 'No reason provided' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full border 
                                            {{ $leave->status === 'Pending' ? 'bg-amber-500/10 text-amber-400 border-amber-500/20' : ($leave->status === 'Approved' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 'bg-red-500/10 text-red-400 border-red-500/20') }}">
                                            {{ $leave->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-slate-500 text-sm font-medium">
                                        <i class="fa-solid fa-umbrella-beach text-xl mb-1.5 block text-slate-600"></i> No leave requests found yet!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- অ্যাসাইনড টাস্ক গ্লাস টেবিল প্যানেল -->
            <div class="glass-panel p-6 rounded-2xl border border-white/5 text-left">
                <h3 class="text-base font-bold text-white uppercase tracking-wider mb-6 flex items-center">
                    <i class="fa-solid fa-list-check text-indigo-400 mr-2"></i> My Assigned Tasks
                </h3>

                <div class="overflow-x-auto rounded-xl border border-white/5">
                    <table class="min-w-full divide-y divide-white/5 bg-white/1">
                        <thead class="bg-white/2">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Task Details</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Due Date</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Current Status</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 text-sm text-slate-300">
                            @forelse($tasks as $task)
                                <tr class="hover:bg-white/2 transition-colors duration-200">
                                    <td class="px-6 py-4">
                                        <span class="font-bold text-white block text-sm">{{ $task->title }}</span>
                                        <span class="text-xs text-slate-400 mt-0.5 block">{{ $task->description }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-xs text-slate-400 font-mono">
                                        {{ \Carbon\Carbon::parse($task->due_date)->format('d M, Y') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full border 
                                            {{ $task->status === 'Pending' ? 'bg-amber-500/10 text-amber-400 border-amber-500/20' : ($task->status === 'In Progress' ? 'bg-blue-500/10 text-blue-400 border-blue-500/20' : 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20') }}">
                                            {{ $task->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <form action="{{ route('employee.tasks.update', $task->id) }}" method="POST" class="flex items-center space-x-2">
                                            @csrf
                                            <select name="status" class="text-xs rounded-lg bg-white/5 border border-white/10 text-white focus:outline-none focus:border-cyan-500 py-1.5 px-2 transition-all">
                                                <option value="Pending" {{ $task->status == 'Pending' ? 'selected' : '' }} class="bg-[#0b0f19]">Pending</option>
                                                <option value="In Progress" {{ $task->status == 'In Progress' ? 'selected' : '' }} class="bg-[#0b0f19]">In Progress</option>
                                                <option value="Completed" {{ $task->status == 'Completed' ? 'selected' : '' }} class="bg-[#0b0f19]">Completed</option>
                                            </select>
                                            <button type="submit" class="bg-cyan-500/10 border border-cyan-500/20 hover:bg-cyan-500 text-cyan-400 hover:text-white font-bold text-xs px-3 py-1.5 rounded-lg transition-all duration-300">Update</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-slate-500 text-sm font-medium">
                                        <i class="fa-regular fa-face-smile text-xl mb-1.5 block text-slate-600"></i> No tasks assigned to you yet! 👍
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- স্মুথ ৩D কার্ড টিল্ট লাইব্রেরি ও মাউস ট্র্যাকিং ডাইনামিক স্ক্রিপ্ট -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.1/vanilla-tilt.min.js"></script>
    <script>
        // ডাইনামিক স্পটলাইটিং ইন্টারেকশন ও টিল্ট কন্ট্রোল
        document.querySelectorAll('.glass-panel').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                card.style.background = `radial-gradient(500px circle at ${x}px ${y}px, rgba(6, 182, 212, 0.08), transparent 50%)`;
            });
            card.addEventListener('mouseleave', () => {
                card.style.background = 'rgba(255, 255, 255, 0.02)';
            });
        });

        // কার্ডস ইনিশিয়ালাইজার
        VanillaTilt.init(document.querySelectorAll("[data-tilt]"), {
            max: 5,
            speed: 300,
            glare: true,
            "max-glare": 0.08,
        });
    </script>
</x-app-layout>