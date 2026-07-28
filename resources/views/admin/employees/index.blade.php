 <x-app-layout>
    <style>
        /* ফ্লুইড ক্যানভাসকে পুরো ব্যাকগ্রাউন্ড জুড়ে ফিক্সড করা */
        #fluid {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 0;
            pointer-events: none;
        }

        /* মেইন কন্টেন্ট এরিয়া ব্যাকগ্রাউন্ড ডার্ক রাখা */
        body, html, .min-h-screen, main {
            background: #060913 !important;
        }

        /* মেইন কন্টেন্ট হোল্ডার গ্লাস কার্ড */
        .glass-container-3d {
            background: rgba(255, 255, 255, 0.02) !important;
            backdrop-filter: blur(20px) saturate(140%);
            -webkit-backdrop-filter: blur(20px) saturate(140%);
            border: 1px solid rgba(255, 255, 255, 0.07) !important;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 10;
        }

        /* টেবিল হেডার ডার্ক ও গ্লাস স্টাইল */
        .glass-thead {
            background: rgba(255, 255, 255, 0.04) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        }

        /* টেবিল রো এর ওপর স্মুথ নিয়ন ট্র্যান্সিশন এবং টেক্সট শিফট মোশন */
        .motion-row {
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        
        .motion-row:hover {
            background: rgba(99, 102, 241, 0.08) !important; /* হালকা বেগুনি/ইন্ডিগো গ্লো */
            box-shadow: inset 4px 0 0 #6366f1; /* বাম পাশে ইলাস্টিক বর্ডার ইন্ডিকেটর */
            transform: translateX(4px); /* ডানে হালকা একটু পপ ইন করবে */
        }

        /* টেক্সট কালারগুলোকে ডার্ক থিমের সাথে মানানসই করা */
        .text-glass-muted {
            color: #94a3b8 !important;
        }
        .text-glass-bright {
            color: #f8fafc !important;
        }

        /* বোতামের জন্য স্পেশাল গ্লো */
        .btn-glow:hover {
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.5);
            transform: translateY(-1px);
        }
    </style>

    <canvas id="fluid"></canvas>

    <div class="relative z-10">
        <x-slot name="header">
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-white leading-tight">
                    {{ __('Employee List') }}
                </h2>
                <a href="{{ route('admin.employees.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-medium transition-all duration-200 btn-glow">
                    + Add Employee
                </a>
            </div>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                @if(session('success'))
                    <div class="bg-emerald-950/50 border border-emerald-500/40 text-emerald-400 px-4 py-3 rounded mb-4 backdrop-blur-md">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="glass-container-3d overflow-hidden sm:rounded-lg p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-white/5 w-full text-left">
                            <thead class="glass-thead">
                                <tr>
                                    <th class="px-6 py-3 text-xs font-bold text-slate-400 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-xs font-bold text-slate-400 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-xs font-bold text-slate-400 uppercase tracking-wider">Department</th>
                                    <th class="px-6 py-3 text-xs font-bold text-slate-400 uppercase tracking-wider">Designation</th>
                                    <th class="px-6 py-3 text-xs font-bold text-slate-400 uppercase tracking-wider">Joined Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5 bg-transparent">
                                @foreach($employees as $employee)
                                    <tr class="motion-row">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center space-x-3">
                                                <div class="shrink-0">
                                                    @if($employee->profile_image)
                                                        <img class="h-10 w-10 rounded-full object-cover border border-white/10 shadow-sm" src="{{ asset('storage/' . $employee->profile_image) }}" alt="{{ $employee->name }}">
                                                    @else
                                                        <div class="h-10 w-10 rounded-full bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 flex items-center justify-center font-bold text-sm shadow-sm">
                                                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="text-sm font-semibold text-glass-bright">{{ $employee->name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-glass-muted">{{ $employee->email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-glass-muted">
                                            {{ $employee->department ? $employee->department->name : 'Not Assigned' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-glass-muted">
                                            {{ $employee->designation ? $employee->designation->name : 'Not Assigned' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-glass-muted">{{ $employee->created_at->format('d M, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const canvas = document.getElementById('fluid');
        const ctx = canvas.getContext('2d');
        let points = [];
        
        function resize() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resize);
        resize();

        window.addEventListener('mousemove', (e) => {
            points.push({
                x: e.clientX,
                y: e.clientY,
                age: 0,
                color: `hsl(${(e.clientX + e.clientY) % 360}, 70%, 60%)`, // কার্সরের পজিশন অনুযায়ী নিয়ন রঙ পাল্টাবে
                vx: (Math.random() - 0.5) * 2,
                vy: (Math.random() - 0.5) * 2
            });
        });

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            for (let i = 0; i < points.length; i++) {
                let p = points[i];
                p.x += p.vx;
                p.y += p.vy;
                p.age++;

                let radius = 45 - (p.age * 0.8);
                if (radius <= 0) {
                    points.splice(i, 1);
                    i--;
                    continue;
                }

                let g = ctx.createRadialGradient(p.x, p.y, 0, p.x, p.y, radius);
                g.addColorStop(0, p.color.replace(')', ', 0.12)'));
                g.addColorStop(1, 'rgba(6, 9, 19, 0)');
                
                ctx.fillStyle = g;
                ctx.beginPath();
                ctx.arc(p.x, p.y, radius, 0, Math.PI * 2);
                ctx.fill();
            }
            requestAnimationFrame(animate);
        }
        animate();
    </script>
</x-app-layout>