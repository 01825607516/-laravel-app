 <x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-8">
        <div class="max-w-7xl mx-auto space-y-8">
            
            <!-- Header Section with Gradient Text -->
            <div class="relative">
                <div class="absolute inset-0 bg-gradient-to-r from-cyan-500/10 via-blue-500/10 to-indigo-500/10 rounded-2xl blur-3xl"></div>
                <div class="relative bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-2xl p-8">
                    <div class="flex justify-between items-start">
                        <div>
                            <h1 class="text-4xl font-black bg-gradient-to-r from-cyan-400 via-blue-400 to-indigo-400 bg-clip-text text-transparent">
                                Welcome Back, Admin 👋
                            </h1>
                            <p class="text-slate-400 mt-2 text-lg">Here is what's happening in your company today.</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-slate-500 uppercase tracking-widest">Last Updated</p>
                            <p class="text-sm text-cyan-400 font-mono mt-1">Just now</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KPI Cards Grid - Enhanced with 3D Effects -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Card 1: Total Employees -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-2xl blur opacity-0 group-hover:opacity-100 transition duration-1000"></div>
                    <div class="relative bg-slate-800/60 backdrop-blur-xl border border-slate-700/50 p-6 rounded-2xl hover:border-cyan-500/50 transition-all duration-300 overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-cyan-500/10 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative z-10">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Employees</p>
                            <h3 class="text-4xl font-black mt-2 text-transparent bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text">150</h3>
                            <p class="text-xs text-slate-500 mt-2">↑ 12% from last month</p>
                        </div>
                        <div class="absolute bottom-0 right-0 w-16 h-16 bg-cyan-400/5 rounded-xl flex items-center justify-center text-3xl opacity-20 group-hover:opacity-100 transition-opacity">👥</div>
                    </div>
                </div>

                <!-- Card 2: Present Today -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-2xl blur opacity-0 group-hover:opacity-100 transition duration-1000"></div>
                    <div class="relative bg-slate-800/60 backdrop-blur-xl border border-slate-700/50 p-6 rounded-2xl hover:border-emerald-500/50 transition-all duration-300 overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative z-10">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Present Today</p>
                            <h3 class="text-4xl font-black mt-2 text-transparent bg-gradient-to-r from-emerald-400 to-teal-400 bg-clip-text">132</h3>
                            <p class="text-xs text-slate-500 mt-2">88% attendance rate</p>
                        </div>
                        <div class="absolute bottom-0 right-0 w-16 h-16 bg-emerald-400/5 rounded-xl flex items-center justify-center text-3xl opacity-20 group-hover:opacity-100 transition-opacity">✅</div>
                    </div>
                </div>

                <!-- Card 3: Absent Today -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-rose-500 to-pink-500 rounded-2xl blur opacity-0 group-hover:opacity-100 transition duration-1000"></div>
                    <div class="relative bg-slate-800/60 backdrop-blur-xl border border-slate-700/50 p-6 rounded-2xl hover:border-rose-500/50 transition-all duration-300 overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-rose-500/10 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative z-10">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Absent Today</p>
                            <h3 class="text-4xl font-black mt-2 text-transparent bg-gradient-to-r from-rose-400 to-pink-400 bg-clip-text">18</h3>
                            <p class="text-xs text-slate-500 mt-2">12% absence rate</p>
                        </div>
                        <div class="absolute bottom-0 right-0 w-16 h-16 bg-rose-400/5 rounded-xl flex items-center justify-center text-3xl opacity-20 group-hover:opacity-100 transition-opacity">❌</div>
                    </div>
                </div>

                <!-- Card 4: Pending Leaves -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-amber-500 to-orange-500 rounded-2xl blur opacity-0 group-hover:opacity-100 transition duration-1000"></div>
                    <div class="relative bg-slate-800/60 backdrop-blur-xl border border-slate-700/50 p-6 rounded-2xl hover:border-amber-500/50 transition-all duration-300 overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/10 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative z-10">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Pending Leaves</p>
                            <h3 class="text-4xl font-black mt-2 text-transparent bg-gradient-to-r from-amber-400 to-orange-400 bg-clip-text">5</h3>
                            <p class="text-xs text-slate-500 mt-2">Awaiting approval</p>
                        </div>
                        <div class="absolute bottom-0 right-0 w-16 h-16 bg-amber-400/5 rounded-xl flex items-center justify-center text-3xl opacity-20 group-hover:opacity-100 transition-opacity">⏳</div>
                    </div>
                </div>
            </div>

            <!-- Analytics Section with 3D Perspective -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Main Chart Container -->
                <div class="lg:col-span-2 group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-cyan-500/20 via-blue-500/20 to-indigo-500/20 rounded-2xl blur opacity-0 group-hover:opacity-100 transition duration-1000"></div>
                    <div class="relative bg-slate-800/60 backdrop-blur-xl border border-slate-700/50 rounded-2xl p-8 hover:border-cyan-500/50 transition-all duration-300">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h3 class="text-xl font-bold text-slate-100">📈 Attendance Analytics</h3>
                                <p class="text-xs text-slate-400 mt-1">Monthly attendance trends</p>
                            </div>
                            <div class="flex gap-2">
                                <button class="px-3 py-1 text-xs font-semibold text-cyan-400 border border-cyan-500/50 rounded-lg hover:bg-cyan-500/10 transition-colors">This Month</button>
                                <button class="px-3 py-1 text-xs font-semibold text-slate-400 border border-slate-700/50 rounded-lg hover:bg-slate-700/30 transition-colors">Last Month</button>
                            </div>
                        </div>

                        <!-- Advanced Chart Visualization -->
                        <div class="space-y-4">
                            <div class="flex items-end gap-2 h-48 bg-gradient-to-b from-slate-700/20 to-transparent rounded-xl p-4 border border-slate-700/30">
                                <div class="flex-1 flex flex-col items-center justify-end gap-2">
                                    <div class="w-full bg-gradient-to-t from-cyan-500 to-cyan-400 rounded-t-lg" style="height: 60%;" data-tooltip="Week 1"></div>
                                    <span class="text-xs text-slate-400">Week 1</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center justify-end gap-2">
                                    <div class="w-full bg-gradient-to-t from-blue-500 to-blue-400 rounded-t-lg" style="height: 75%;"></div>
                                    <span class="text-xs text-slate-400">Week 2</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center justify-end gap-2">
                                    <div class="w-full bg-gradient-to-t from-indigo-500 to-indigo-400 rounded-t-lg" style="height: 85%;"></div>
                                    <span class="text-xs text-slate-400">Week 3</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center justify-end gap-2">
                                    <div class="w-full bg-gradient-to-t from-purple-500 to-purple-400 rounded-t-lg" style="height: 92%;"></div>
                                    <span class="text-xs text-slate-400">Week 4</span>
                                </div>
                            </div>

                            <!-- Legend -->
                            <div class="grid grid-cols-3 gap-4">
                                <div class="flex items-center gap-2 px-3 py-2 bg-slate-700/30 rounded-lg border border-slate-700/50">
                                    <div class="w-2 h-2 rounded-full bg-cyan-400"></div>
                                    <span class="text-xs text-slate-300">Present: 88%</span>
                                </div>
                                <div class="flex items-center gap-2 px-3 py-2 bg-slate-700/30 rounded-lg border border-slate-700/50">
                                    <div class="w-2 h-2 rounded-full bg-rose-400"></div>
                                    <span class="text-xs text-slate-300">Absent: 8%</span>
                                </div>
                                <div class="flex items-center gap-2 px-3 py-2 bg-slate-700/30 rounded-lg border border-slate-700/50">
                                    <div class="w-2 h-2 rounded-full bg-amber-400"></div>
                                    <span class="text-xs text-slate-300">Leave: 4%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activity Feed with Glassmorphism -->
                <div class="group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-indigo-500/20 via-purple-500/20 to-pink-500/20 rounded-2xl blur opacity-0 group-hover:opacity-100 transition duration-1000"></div>
                    <div class="relative bg-slate-800/60 backdrop-blur-xl border border-slate-700/50 rounded-2xl p-6 hover:border-indigo-500/50 transition-all duration-300 max-h-80 overflow-y-auto">
                        <h3 class="text-lg font-bold text-slate-100 mb-4 flex items-center gap-2">
                            <span class="text-xl">🔔</span>
                            <span>Recent Activities</span>
                            <span class="ml-auto w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                        </h3>
                        
                        <ul class="space-y-3">
                            <!-- Activity 1 -->
                            <li class="flex gap-3 p-3 rounded-xl bg-gradient-to-r from-emerald-500/10 to-transparent border border-emerald-500/20 hover:border-emerald-500/50 transition-all group/item cursor-pointer">
                                <div class="w-8 h-8 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-400 flex-shrink-0 text-sm">✓</div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-slate-200 group-hover/item:text-cyan-400 transition-colors">John Doe checked in</p>
                                    <p class="text-xs text-slate-500 mt-0.5">at 09:15 AM</p>
                                </div>
                                <span class="text-xs text-slate-500 flex-shrink-0">2m ago</span>
                            </li>

                            <!-- Activity 2 -->
                            <li class="flex gap-3 p-3 rounded-xl bg-gradient-to-r from-amber-500/10 to-transparent border border-amber-500/20 hover:border-amber-500/50 transition-all group/item cursor-pointer">
                                <div class="w-8 h-8 rounded-full bg-amber-500/20 flex items-center justify-center text-amber-400 flex-shrink-0 text-sm">📋</div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-slate-200 group-hover/item:text-cyan-400 transition-colors">Jane Smith applied for Leave</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Casual Leave - 2 days</p>
                                </div>
                                <span class="text-xs text-slate-500 flex-shrink-0">5m ago</span>
                            </li>

                            <!-- Activity 3 -->
                            <li class="flex gap-3 p-3 rounded-xl bg-gradient-to-r from-indigo-500/10 to-transparent border border-indigo-500/20 hover:border-indigo-500/50 transition-all group/item cursor-pointer">
                                <div class="w-8 h-8 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400 flex-shrink-0 text-sm">✏️</div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-slate-200 group-hover/item:text-cyan-400 transition-colors">New task assigned</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Team Alpha - Project Alpha</p>
                                </div>
                                <span class="text-xs text-slate-500 flex-shrink-0">12m ago</span>
                            </li>

                            <!-- Activity 4 -->
                            <li class="flex gap-3 p-3 rounded-xl bg-gradient-to-r from-rose-500/10 to-transparent border border-rose-500/20 hover:border-rose-500/50 transition-all group/item cursor-pointer">
                                <div class="w-8 h-8 rounded-full bg-rose-500/20 flex items-center justify-center text-rose-400 flex-shrink-0 text-sm">⚠️</div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-slate-200 group-hover/item:text-cyan-400 transition-colors">Leave request rejection</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Mike Johnson - Policy conflict</p>
                                </div>
                                <span class="text-xs text-slate-500 flex-shrink-0">18m ago</span>
                            </li>

                            <!-- Activity 5 -->
                            <li class="flex gap-3 p-3 rounded-xl bg-gradient-to-r from-cyan-500/10 to-transparent border border-cyan-500/20 hover:border-cyan-500/50 transition-all group/item cursor-pointer">
                                <div class="w-8 h-8 rounded-full bg-cyan-500/20 flex items-center justify-center text-cyan-400 flex-shrink-0 text-sm">📊</div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-slate-200 group-hover/item:text-cyan-400 transition-colors">Monthly report generated</p>
                                    <p class="text-xs text-slate-500 mt-0.5">September 2026 - Ready to view</p>
                                </div>
                                <span class="text-xs text-slate-500 flex-shrink-0">1h ago</span>
                            </li>
                        </ul>

                        <!-- View All Link -->
                        <button class="w-full mt-4 py-2 px-4 text-sm font-semibold text-cyan-400 border border-cyan-500/30 rounded-lg hover:bg-cyan-500/10 hover:border-cyan-500/60 transition-all duration-300">
                            View All Activities →
                        </button>
                    </div>
                </div>
            </div>

            <!-- Bottom Stats Row -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="group relative overflow-hidden rounded-2xl">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-2xl blur opacity-30 group-hover:opacity-100 transition duration-1000"></div>
                    <div class="relative bg-slate-800/60 backdrop-blur-xl border border-slate-700/50 p-6 rounded-2xl">
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Department</p>
                        <h4 class="text-2xl font-black text-slate-100 mt-2">12</h4>
                        <p class="text-xs text-slate-500 mt-2">Active departments</p>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-2xl">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl blur opacity-30 group-hover:opacity-100 transition duration-1000"></div>
                    <div class="relative bg-slate-800/60 backdrop-blur-xl border border-slate-700/50 p-6 rounded-2xl">
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Payroll</p>
                        <h4 class="text-2xl font-black text-slate-100 mt-2">$850k</h4>
                        <p class="text-xs text-slate-500 mt-2">This month total</p>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-2xl">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-2xl blur opacity-30 group-hover:opacity-100 transition duration-1000"></div>
                    <div class="relative bg-slate-800/60 backdrop-blur-xl border border-slate-700/50 p-6 rounded-2xl">
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Tasks</p>
                        <h4 class="text-2xl font-black text-slate-100 mt-2">47</h4>
                        <p class="text-xs text-slate-500 mt-2">Pending completion</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        /* Smooth scrollbar for activity feed */
        div::-webkit-scrollbar {
            width: 6px;
        }
        div::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.3);
            border-radius: 10px;
        }
        div::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #06b6d4, #0ea5e9);
            border-radius: 10px;
        }
        div::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #0ea5e9, #6366f1);
        }

        /* Hover lift animation */
        @keyframes hover-lift {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-4px); }
            100% { transform: translateY(0px); }
        }

        .group:hover {
            animation: none;
        }

        /* Glow animation */
        @keyframes glow-pulse {
            0%, 100% { box-shadow: 0 0 20px rgba(6, 182, 212, 0.3); }
            50% { box-shadow: 0 0 40px rgba(6, 182, 212, 0.6); }
        }
    </style>
</x-app-layout>
