 <x-app-layout>
    <!-- কাস্টম ৩D টিল্ট, গ্লাস-মরফিজম ও ফ্লুইড ক্যানভাস সিএসএস -->
    <style>
        /* ফ্লুইড ক্যানভাসকে পুরো ব্যাকগ্রাউন্ড জুড়ে ফিক্সড করা */
        #fluid {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 0;
            pointer-events: none; /* যাতে ক্লিকের কোনো সমস্যা না হয় */
        }

        /* মেইন কন্টেন্ট এরিয়া ব্যাকগ্রাউন্ড ট্র্যান্সপারেন্ট রাখা যাতে স্মোক দেখা যায় */
        body, html, .min-h-screen, main {
            background: #060913 !important;
        }

        /* কার্ডগুলোকে ৩D গ্লাস কার্ডে রূপান্তর */
        .glass-card-3d {
            background: rgba(255, 255, 255, 0.02) !important;
            backdrop-filter: blur(20px) saturate(140%);
            -webkit-backdrop-filter: blur(20px) saturate(140%);
            border: 1px solid rgba(255, 255, 255, 0.07) !important;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            transition: transform 0.2s cubic-bezier(0.25, 1, 0.5, 1), box-shadow 0.2s ease;
            transform-style: preserve-3d;
            perspective: 1000px;
            position: relative;
            z-index: 10;
        }

        .glass-card-3d > * {
            transform: translateZ(30px);
        }

        .glass-card-3d p {
            color: #94a3b8 !important;
        }

        .chart-pulse {
            position: relative;
            background: rgba(255, 255, 255, 0.01) !important;
            border: 1px dashed rgba(255, 255, 255, 0.1) !important;
            color: #94a3b8 !important;
        }
    </style>

    <!-- স্মোক/ফ্লুইড অ্যানিমেশনের জন্য ক্যানভাস নোড -->
    <canvas id="fluid"></canvas>

    <div class="relative z-10">
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Admin Dashboard') }}
            </h2>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- টপ গ্রিড -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    
                    <div class="glass-card-3d p-6 rounded-xl flex items-center justify-between dynamic-tilt">
                        <div>
                            <p class="text-sm font-medium">Total Employees</p>
                            <h3 class="text-3xl font-bold text-white mt-1">150</h3>
                        </div>
                        <div class="w-12 h-12 bg-blue-500/10 text-blue-400 rounded-lg flex items-center justify-center text-xl">👥</div>
                    </div>

                    <div class="glass-card-3d p-6 rounded-xl flex items-center justify-between dynamic-tilt">
                        <div>
                            <p class="text-sm font-medium">Present Today</p>
                            <h3 class="text-3xl font-bold text-emerald-400 mt-1">132</h3>
                        </div>
                        <div class="w-12 h-12 bg-emerald-500/10 text-emerald-400 rounded-lg flex items-center justify-center text-xl">✅</div>
                    </div>

                    <div class="glass-card-3d p-6 rounded-xl flex items-center justify-between dynamic-tilt">
                        <div>
                            <p class="text-sm font-medium">Absent Today</p>
                            <h3 class="text-3xl font-bold text-red-400 mt-1">18</h3>
                        </div>
                        <div class="w-12 h-12 bg-red-500/10 text-red-400 rounded-lg flex items-center justify-center text-xl">❌</div>
                    </div>

                    <div class="glass-card-3d p-6 rounded-xl flex items-center justify-between dynamic-tilt">
                        <div>
                            <p class="text-sm font-medium">Pending Leaves</p>
                            <h3 class="text-3xl font-bold text-amber-400 mt-1">5</h3>
                        </div>
                        <div class="w-12 h-12 bg-amber-500/10 text-amber-400 rounded-lg flex items-center justify-center text-xl">⏳</div>
                    </div>
                </div>

                <!-- চার্ট এবং অ্যাক্টিভিটি এরিয়া -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <div class="glass-card-3d p-6 rounded-xl lg:col-span-2 dynamic-tilt">
                        <h4 class="text-lg font-bold text-white mb-4">Attendance Analytics</h4>
                        <div class="w-full h-64 chart-pulse rounded-lg flex items-center justify-center">
                            [ Monthly Attendance Bar Chart Placeholder ]
                        </div>
                    </div>

                    <div class="glass-card-3d p-6 rounded-xl dynamic-tilt">
                        <h4 class="text-lg font-bold text-white mb-4">Recent Activities</h4>
                        <ul class="space-y-4">
                            <li class="flex items-start space-x-3 text-sm">
                                <span class="text-emerald-400 mt-0.5">●</span>
                                <p class="text-slate-300"><strong class="text-white">John Doe</strong> checked in at 09:15 AM</p>
                            </li>
                            <li class="flex items-start space-x-3 text-sm">
                                <span class="text-amber-400 mt-0.5">●</span>
                                <p class="text-slate-300"><strong class="text-white">Jane Smith</strong> applied for Casual Leave</p>
                            </li>
                            <li class="flex items-start space-x-3 text-sm">
                                <span class="text-blue-400 mt-0.5">●</span>
                                <p class="text-slate-300"><strong class="text-white">Admin</strong> assigned a new task to Team Alpha</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ৩D ইলাস্টিক টিল্ট স্ক্রিপ্ট -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.dynamic-tilt');
            cards.forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left; 
                    const y = e.clientY - rect.top; 
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    const rotateX = ((centerY - y) / centerY) * 8;
                    const rotateY = ((x - centerX) / centerX) * 8;
                    
                    card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'rotateX(0deg) rotateY(0deg)';
                });
            });
        });
    </script>

    <!-- হালকা ও ফাস্ট কাস্টম কার্সর স্মোক/ফ্লুইড ইঞ্জিন লজিক -->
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
            // মাউস নড়ালে নতুন স্মোক পার্টিকেল জেনারেট হবে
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
            
            // স্মোক ট্রেইল ড্রয়িং লুপ
            for (let i = 0; i < points.length; i++) {
                let p = points[i];
                p.x += p.vx;
                p.y += p.vy;
                p.age++;

                let radius = 45 - (p.age * 0.8); // স্মোক আস্তে আস্তে ছড়াবে ও মিলিয়ে যাবে
                if (radius <= 0) {
                    points.splice(i, 1);
                    i--;
                    continue;
                }

                // গ্লোয়িং স্মোক গ্রেডিয়েন্ট
                let g = ctx.createRadialGradient(p.x, p.y, 0, p.x, p.y, radius);
                g.addColorStop(0, p.color.replace(')', ', 0.15)'));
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