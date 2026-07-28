 <x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* হাইপার গ্লাস প্যানেল */
        .glass-panel {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.07);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4), inset 0 1px 1px rgba(255, 255, 255, 0.1);
        }
        
        /* বাটন শাইন ইফেক্ট */
        .btn-shine {
            position: relative;
            overflow: hidden;
        }
        .btn-shine::before {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
            transform: skewX(-20deg);
        }
        .btn-shine:hover::before { left: 200%; transition: left 0.6s ease-in-out; }
    </style>

    <x-slot name="header">
        <h2 class="font-extrabold text-xl text-white tracking-tight leading-tight">
            {{ __('My Payroll & Payslips') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#030611] min-h-screen text-slate-300 relative overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-[50vw] h-[50vw] rounded-full bg-cyan-500/5 blur-[120px] pointer-events-none z-0"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[50vw] h-[50vw] rounded-full bg-indigo-500/5 blur-[120px] pointer-events-none z-0"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10 font-['Plus_Jakarta_Sans']">
            
            <div class="glass-panel p-8 rounded-2xl border border-white/5" data-spotlight>
                <h3 class="text-lg font-bold text-white uppercase tracking-wider mb-6 flex items-center">
                    <i class="fa-solid fa-credit-card text-cyan-400 mr-2.5"></i> Salary History
                </h3>

                <div class="overflow-x-auto rounded-xl border border-white/5">
                    <table class="min-w-full divide-y divide-white/5 bg-white/1">
                        <thead class="bg-white/2">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Month</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Basic Salary</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Allowance</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Deduction</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Net Salary</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 text-sm text-slate-300">
                            @forelse($salaries as $salary)
                                <tr class="hover:bg-white/2 transition-colors duration-200">
                                    <td class="px-6 py-4 font-bold text-white">
                                        {{ $salary->month }}
                                    </td>
                                    
                                    <td class="px-6 py-4 text-slate-400 font-mono">
                                        {{ number_format($salary->basic_salary) }} BDT
                                    </td>
                                    
                                    <td class="px-6 py-4 text-emerald-400 font-mono font-medium">
                                        +{{ number_format($salary->allowance) }} BDT
                                    </td>
                                    
                                    <td class="px-6 py-4 text-rose-400 font-mono font-medium">
                                        -{{ number_format($salary->deduction) }} BDT
                                    </td>
                                    
                                    <td class="px-6 py-4 font-extrabold text-cyan-400 font-mono text-base">
                                        {{ number_format($salary->net_salary) }} BDT
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1.5 animate-pulse"></span>
                                            {{ $salary->status }}
                                        </span>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <a href="{{ route('employee.salaries.payslip', $salary->id) }}" target="_blank" class="btn-shine bg-cyan-500/10 border border-cyan-500/20 hover:bg-cyan-500 text-cyan-400 hover:text-white font-bold text-xs px-3.5 py-2 rounded-xl transition-all duration-300 inline-flex items-center shadow-md hover:shadow-[0_0_15px_rgba(6,182,212,0.3)]">
                                            <i class="fa-regular fa-file-pdf mr-1.5 text-sm"></i> Payslip
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-slate-500 text-sm font-medium">
                                        <i class="fa-solid fa-wallet text-2xl mb-2 block text-slate-600"></i> No payroll reports generated yet!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-spotlight]').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                card.style.background = `radial-gradient(600px circle at ${x}px ${y}px, rgba(6, 182, 212, 0.08), transparent 50%)`;
            });
            card.addEventListener('mouseleave', () => {
                card.style.background = 'rgba(255, 255, 255, 0.02)';
            });
        });
    </script>
</x-app-layout>