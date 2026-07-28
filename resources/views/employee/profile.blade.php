 <x-app-layout>
    <!-- ফন্ট, গ্লোবাল আইকন কিট ইনজেকশন -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* হাইপার গ্লাস প্যানেল - ডিফল্ট স্টেট */
        .glass-card {
            background: rgba(255, 255, 255, 0.02) !important;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.07) !important;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4), inset 0 1px 1px rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
            transition: border-color 0.3s ease;
        }
        
        /* কার্সরের গ্লো ট্র্যাকিং লেয়ার */
        .glass-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(400px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), rgba(6, 182, 212, 0.12), transparent 60%);
            z-index: 1;
            pointer-events: none; /* মাউস ক্লিক বা সিলেকশনে যেন বাধা না দেয় */
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        
        .glass-card:hover::before {
            opacity: 1;
        }

        /* কার্ডের ভেতরের কন্টেন্ট যেন গ্লো লেয়ারের উপরে থাকে */
        .glass-card > * {
            position: relative;
            z-index: 2;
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

    <!-- ড্যাশবোর্ড হেডার স্লট -->
    <x-slot name="header">
        <h2 class="font-extrabold text-xl text-white tracking-tight leading-tight">
            {{ __('My Profile') }}
        </h2>
    </x-slot>

    <!-- মেইন কন্টেইনার রেপ -->
    <div class="py-12 bg-[#030611] min-h-screen text-slate-300 relative overflow-hidden">
        <!-- ব্যাকগ্রাউন্ড গ্লোয়িং ফ্লুইড ওআরবি -->
        <div class="absolute top-[-10%] right-[-10%] w-[50vw] h-[50vw] rounded-full bg-cyan-500/5 blur-[120px] pointer-events-none z-0"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[50vw] h-[50vw] rounded-full bg-indigo-500/5 blur-[120px] pointer-events-none z-0"></div>

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6 relative z-10 font-['Plus_Jakarta_Sans']">
            
            <!-- সাকসেস নোটিফিকেশন -->
            @if(session('success'))
                <div class="bg-emerald-500/10 text-emerald-400 p-4 rounded-xl text-sm border border-emerald-500/20 backdrop-blur-md flex items-center shadow-md">
                    <i class="fa-solid fa-circle-check text-lg mr-2 animate-bounce"></i>
                    <div><span class="font-bold">🎉 Success!</span> {{ session('success') }}</div>
                </div>
            @endif

            <!-- এরর নোটিফিকেশন -->
            @if ($errors->any())
                <div class="bg-rose-500/10 text-rose-400 p-4 rounded-xl text-sm border border-rose-500/20 backdrop-blur-md shadow-md space-y-2">
                    <div class="flex items-center font-bold">
                        <i class="fa-solid fa-triangle-exclamation text-lg mr-2"></i>
                        <span>⚠️ Please fix the following errors:</span>
                    </div>
                    <ul class="list-none pl-6 text-xs space-y-1 text-rose-300/90">
                        @foreach ($errors->all() as $error)
                            <li class="flex items-center gap-1.5">
                                <span class="w-1 h-1 rounded-full bg-rose-400"></span>{{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- পার্সোনাল ইনফরমেশন কার্ড (স্পটলাইট ট্র্যাকিং সহ) -->
            <div class="glass-card p-8 rounded-2xl border border-white/5" id="profileSpotlightCard">
                <!-- জাস্ট এক্সট্রা সেফটি র‍্যাপার কার্সার ট্র্যাকিং মেইনটেইন করার জন্য -->
                <div>
                    <h3 class="text-lg font-bold text-white uppercase tracking-wider mb-8 flex items-center">
                        <i class="fa-solid fa-circle-user text-cyan-400 mr-2.5"></i> Personal Information
                    </h3>
                    
                    <form action="{{ route('employee.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                        @csrf
                        
                        <!-- প্রোফাইল ইমেজ আপলোড সেকশন -->
                        <div class="flex flex-col sm:flex-row items-center gap-6 p-4 rounded-xl bg-white/1 border border-white/5">
                            <div class="shrink-0 relative group">
                                @if($user->profile_image)
                                    <img class="h-24 w-24 object-cover rounded-full border-2 border-cyan-500/60 shadow-[0_0_15px_rgba(6,182,212,0.3)] transition-transform duration-300 group-hover:scale-105" src="{{ asset('storage/' . $user->profile_image) }}" alt="Profile image">
                                @else
                                    <div class="h-24 w-24 rounded-full bg-gradient-to-br from-cyan-500/20 to-indigo-500/20 flex items-center justify-center text-3xl font-black text-white border border-white/10 shadow-[0_0_15px_rgba(6,182,212,0.2)]">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="absolute -bottom-1 -right-1 bg-cyan-500 text-white rounded-full p-1.5 text-xs shadow-md border border-[#030611] no-print">
                                    <i class="fa-solid fa-camera"></i>
                                </div>
                            </div>
                            
                            <div class="flex-1 w-full text-center sm:text-left">
                                <label class="block">
                                    <span class="sr-only">Choose profile photo</span>
                                    <input type="file" name="profile_image" class="block w-full text-sm text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-cyan-500/10 file:text-cyan-400 hover:file:bg-cyan-500 hover:file:text-white file:transition-all file:duration-300 cursor-pointer"/>
                                </label>
                                <p class="text-[11px] text-slate-500 mt-2 font-medium">
                                    <i class="fa-solid fa-info-circle text-slate-600 mr-1"></i> Supported formats: JPEG, PNG, JPG (Max 2MB)
                                </p>
                            </div>
                        </div>

                        <!-- ইনপুট গ্রিড -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- ফুল নেম -->
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Full Name</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-500 text-sm">
                                        <i class="fa-regular fa-user"></i>
                                    </span>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="glass-input pl-10 block w-full rounded-xl py-3 text-sm focus:ring-0">
                                </div>
                            </div>
                            
                            <!-- ইমেইল এড্রেস -->
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Email Address</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-500 text-sm">
                                        <i class="fa-regular fa-envelope"></i>
                                    </span>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="glass-input pl-10 block w-full rounded-xl py-3 text-sm focus:ring-0">
                                </div>
                            </div>
                        </div>

                        <!-- সাবমিট বাটন অ্যাকশন -->
                        <div class="text-right border-t border-white/5 pt-6">
                            <button type="submit" class="btn-glow bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold text-xs px-6 py-3.5 rounded-xl uppercase tracking-wider transition-all duration-300 shadow-md hover:shadow-[0_0_20px_rgba(6,182,212,0.4)] cursor-pointer">
                                <i class="fa-solid fa-floppy-disk mr-1.5 text-sm"></i> Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- আল্ট্রা-রিয়েলটাইম কার্সার স্পটলাইট ইফেক্ট স্ক্রিপ্ট -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const card = document.getElementById('profileSpotlightCard');
            if (card) {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    // মাউসের রিয়েলটাইম পজিশন ক্যালকুলেট করে CSS ভেরিয়েবলে পুশ করা হচ্ছে
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    card.style.setProperty('--mouse-x', `${x}px`);
                    card.style.setProperty('--mouse-y', `${y}px`);
                });
            }
        });
    </script>
</x-app-layout>