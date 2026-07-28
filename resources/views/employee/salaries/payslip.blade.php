 <!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip - {{ $salary->month }}</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* লারাভেলের ডিফল্ট বডি ব্যাকগ্রাউন্ডকে বাইপাস করার জন্য !important ব্যবহার */
        html, body {
            background-color: #030611 !important;
            color: #cbd5e1 !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            min-height: 100vh;
        }

        /* আল্ট্রা গ্লাস-মরফিজম বিল্ড */
        .glass-container {
            background: rgba(255, 255, 255, 0.02) !important;
            backdrop-filter: blur(25px) saturate(180%) !important;
            -webkit-backdrop-filter: blur(25px) saturate(180%) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.6), inset 0 1px 1px rgba(255, 255, 255, 0.1) !important;
        }

        .text-neon {
            background: linear-gradient(90deg, #06B6D4, #6366F1);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* প্রিন্ট করার জন্য ক্লাসিক লাইট মোড অটোমেটিক সক্রিয় হবে */
        @media print {
            .no-print { 
                display: none !important; 
            }
            html, body {
                background: #ffffff !important;
                color: #000000 !important;
                padding: 0 !important;
            }
            .glass-container {
                background: #ffffff !important;
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                max-w: 100% !important;
            }
            .text-white, .text-slate-300, .text-slate-400 {
                color: #000000 !important;
            }
            .text-neon {
                -webkit-text-fill-color: initial !important;
                background: none !important;
                color: #000000 !important;
                font-weight: bold !important;
            }
            .border-white\/5, .border-white\/10 {
                border-color: #cbd5e1 !important;
            }
            .bg-white\/2, .bg-white\/1 {
                background-color: #f1f5f9 !important;
            }
            .text-emerald-400 { color: #15803d !important; }
            .text-rose-400 { color: #b91c1c !important; }
            .text-cyan-400 { color: #0369a1 !important; }
        }
    </style>
</head>
<body class="py-10 sm:py-20 relative overflow-x-hidden">

    <div class="no-print absolute top-[-10%] left-[-10%] w-[50vw] h-[50vw] rounded-full bg-cyan-500/10 blur-[150px] pointer-events-none z-0"></div>
    <div class="no-print absolute bottom-[-10%] right-[-10%] w-[50vw] h-[50vw] rounded-full bg-indigo-500/10 blur-[150px] pointer-events-none z-0"></div>

    <div class="glass-container max-w-3xl mx-auto p-6 sm:p-10 rounded-3xl relative z-10 transition-all duration-300">
        
        <div class="flex flex-col sm:flex-row justify-between items-center border-b border-white/10 pb-6 mb-8 gap-4">
            <div class="text-center sm:text-left">
                <h1 class="text-2xl font-black tracking-tight text-white uppercase flex items-center gap-2">
                    <span class="text-neon">👑 COMPANY NAME</span>
                </h1>
                <p class="text-[10px] font-bold uppercase tracking-widest text-cyan-400 mt-1">
                    <i class="fa-solid fa-file-invoice-dollar mr-1"></i> Employee Salary Slip
                </p>
            </div>
            
            <button onclick="window.print()" class="no-print bg-gradient-to-r from-cyan-500 to-blue-600 text-white px-5 py-2.5 rounded-xl text-xs font-bold shadow-lg hover:shadow-[0_0_20px_rgba(6,182,212,0.4)] transition-all duration-300 cursor-pointer flex items-center">
                <i class="fa-solid fa-print mr-2"></i> Print Payslip
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8 text-sm">
            <div class="p-5 rounded-2xl bg-white/1 border border-white/5">
                <p class="text-slate-500 uppercase font-bold text-[10px] tracking-wider mb-2">Employee Information</p>
                <p class="text-base font-extrabold text-white">{{ $salary->user->name }}</p>
                <p class="text-slate-400 text-xs mt-1">
                    <i class="fa-regular fa-envelope mr-1 text-slate-500"></i> {{ $salary->user->email }}
                </p>
            </div>
            <div class="p-5 rounded-2xl bg-white/1 border border-white/5 sm:text-right flex flex-col sm:items-end justify-between">
                <div>
                    <p class="text-slate-500 uppercase font-bold text-[10px] tracking-wider mb-2">Payslip Details</p>
                    <p class="text-base font-extrabold text-white">Month: {{ $salary->month }}</p>
                </div>
                <p class="text-slate-400 text-xs mt-2 sm:mt-0">
                    Status: 
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        <span class="w-1 h-1 rounded-full bg-emerald-400 mr-1 animate-pulse"></span>
                        {{ $salary->status }}
                    </span>
                </p>
            </div>
        </div>

        <div class="border border-white/5 rounded-2xl overflow-hidden mb-8 text-sm">
            <table class="min-w-full divide-y divide-white/5 bg-white/1">
                <thead class="bg-white/2">
                    <tr>
                        <th class="px-6 py-4 text-left font-bold text-slate-400 uppercase tracking-wider text-xs">Description</th>
                        <th class="px-6 py-4 text-right font-bold text-slate-400 uppercase tracking-wider text-xs">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-slate-300">
                    <tr class="hover:bg-white/1 transition-colors">
                        <td class="px-6 py-4 font-medium">Basic Salary</td>
                        <td class="px-6 py-4 text-right font-mono font-bold text-white">{{ number_format($salary->basic_salary) }} ৳</td>
                    </tr>
                    <tr class="hover:bg-white/1 transition-colors">
                        <td class="px-6 py-4 font-medium text-emerald-400">Allowance / Bonus (+)</td>
                        <td class="px-6 py-4 text-right font-mono font-bold text-emerald-400">+{{ number_format($salary->allowance) }} ৳</td>
                    </tr>
                    <tr class="hover:bg-white/1 transition-colors">
                        <td class="px-6 py-4 font-medium text-rose-400">Deduction (-)</td>
                        <td class="px-6 py-4 text-right font-mono font-bold text-rose-400">-{{ number_format($salary->deduction) }} ৳</td>
                    </tr>
                    <tr class="bg-white/2 font-black text-base">
                        <td class="px-6 py-4 text-white">Net Paid Salary</td>
                        <td class="px-6 py-4 text-right font-mono text-lg text-neon">{{ number_format($salary->net_salary) }} ৳</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="text-center text-[10px] sm:text-xs text-slate-500 mt-12 border-t border-white/10 pt-5 flex items-center justify-center gap-1.5">
            <i class="fa-solid fa-circle-check text-cyan-500/40 no-print"></i>
            This is a computer-generated document, no physical signature is required.
        </div>
    </div>
</body>
</html>