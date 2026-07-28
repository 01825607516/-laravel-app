 <x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* হাইপার গ্লাস প্যানেল */
        .glass-card {
            background: rgba(255, 255, 255, 0.02) !important;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.07) !important;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4), inset 0 1px 1px rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
            z-index: 2;
        }

        /* কার্ডের ভেতরের কন্টেন্ট ফোরগ্রাউন্ডে রাখার জন্য */
        .glass-card > * {
            position: relative;
            z-index: 3;
        }

        /* মাউসের সাথে দড়ি দিয়ে বাঁধা গ্লোয়িং মেটাল অরবিটার */
        #doriOrb {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.15) 0%, rgba(99, 102, 241, 0.05) 50%, transparent 100%);
            pointer-events: none;
            z-index: 1;
            transform: translate(-50%, -50%);
            will-change: transform;
        }

        /* কাস্টম ইনপুট নিয়ন ফোকাস গ্লো */
        .glass-input {
            background: rgba(255, 255, 255, 0.03) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            color: #ffffff !important;
            transition: all 0.3s ease;
        }
        .glass-input:focus {
            border-color: #06B6D4 !important;
            outline: none !important;
            box-shadow: 0 0 15px rgba(6, 182, 212, 0.25) !important;
        }

        /* বাটন শাইন ইফেক্ট */
        .btn-glow {
            position: relative;
            overflow: hidden;
        }
        .btn-glow::before {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
            transform: skewX(-20deg);
        }
        .btn-glow:hover::before { left: 200%; transition: left 0.6s ease-in-out; }
    </style>

    <x-slot name="header">
        <h2 class="font-extrabold text-xl text-white tracking-tight leading-tight">
            {{ __('Account Settings') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#030611] min-h-screen text-slate-300 relative overflow-hidden">
        <div class="absolute top-[-10%] right-[-10%] w-[50vw] h-[50vw] rounded-full bg-cyan-500/5 blur-[120px] pointer-events-none z-0"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[50vw] h-[50vw] rounded-full bg-indigo-500/5 blur-[120px] pointer-events-none z-0"></div>

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6 relative z-10 font-['Plus_Jakarta_Sans']">
            
            @if(session('success'))
                <div class="bg-emerald-500/10 text-emerald-400 p-4 rounded-xl text-sm border border-emerald-500/20 backdrop-blur-md flex items-center shadow-md">
                    <i class="fa-solid fa-circle-check text-lg mr-2 animate-bounce"></i>
                    <div><span class="font-bold">🎉 Success!</span> {{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-500/10 text-rose-400 p-4 rounded-xl text-sm border border-rose-500/20 backdrop-blur-md flex items-center shadow-md">
                    <i class="fa-solid fa-triangle-exclamation text-lg mr-2"></i>
                    <div><span class="font-bold">⚠️ Error!</span> {{ session('error') }}</div>
                </div>
            @endif

            <div class="glass-card p-8 rounded-2xl border border-white/5" id="settingsCard">
                <div id="doriOrb"></div>

                <div>
                    <h3 class="text-lg font-bold text-white uppercase tracking-wider mb-2 flex items-center">
                        <i class="fa-solid fa-lock text-cyan-400 mr-2.5"></i> Change Password
                    </h3>
                    <p class="text-xs text-slate-500 mb-8 font-medium">
                        Ensure your account is using a long, random password to stay secure.
                    </p>
                    
                    <form action="{{ route('employee.password.change') }}" method="POST" class="space-y-6 max-w-xl">
                        @csrf
                        
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Current Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-500 text-sm">
                                    <i class="fa-solid fa-key"></i>
                                </span>
                                <input type="password" name="current_password" required class="glass-input pl-10 block w-full rounded-xl py-3 text-sm focus:ring-0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">New Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-500 text-sm">
                                    <i class="fa-solid fa-lock-open"></i>
                                </span>
                                <input type="password" name="new_password" required class="glass-input pl-10 block w-full rounded-xl py-3 text-sm focus:ring-0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Confirm New Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-500 text-sm">
                                    <i class="fa-solid fa-shield-halved"></i>
                                </span>
                                <input type="password" name="new_password_confirmation" required class="glass-input pl-10 block w-full rounded-xl py-3 text-sm focus:ring-0">
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="btn-glow bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold text-xs px-6 py-3.5 rounded-xl uppercase tracking-wider transition-all duration-300 shadow-md hover:shadow-[0_0_20px_rgba(6,182,212,0.4)] cursor-pointer">
                                <i class="fa-solid fa-shield-keyhole mr-1.5 text-sm"></i> Change Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const card = document.getElementById('settingsCard');
            const orb = document.getElementById('doriOrb');
            
            if (card && orb) {
                // মাউসের টার্গেট পজিশন
                let targetX = 0;
                let targetY = 0;
                
                // গ্লোয়িং বলের কারেন্ট পজিশন
                let currentX = 0;
                let currentY = 0;
                
                // ইলাস্টিক/স্প্রিং ফিজিক্সের ধ্রুবক (Spring Constant & Friction)
                const speed = 0.08; // কত স্পিডে দুলবে (কম হলে দড়ি বেশি লম্বা মনে হবে)
                
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    targetX = e.clientX - rect.left;
                    targetY = e.clientY - rect.top;
                });

                card.addEventListener('mouseenter', () => {
                    orb.style.opacity = '1';
                });

                card.addEventListener('mouseleave', () => {
                    orb.style.opacity = '0';
                });

                // রিফ্রেশ-রেট ফ্রেম লুপ (অ্যানিমেশন স্মুথ করার জন্য)
                function animateDori() {
                    // লিনিয়ার ইন্টারপোলেশন ফিজিক্স ফর্মুলা (মাউসের দিকে ধীরে দুলতে দুলতে এগোনো)
                    currentX += (targetX - currentX) * speed;
                    currentY += (targetY - currentY) * speed;
                    
                    orb.style.transform = `translate3d(calc(${currentX}px - 50%), calc(${currentY}px - 50%), 0)`;
                    
                    requestAnimationFrame(animateDori);
                }
                
                // অ্যানিমেশন লুপ স্টার্ট
                animateDori();
            }
        });
    </script>
</x-app-layout>