 <x-guest-layout>
    <!-- গ্লোয়িং ব্যাকগ্রাউন্ড অর্বস (কার্ডের পেছনে সুন্দর গ্লো ইফেক্ট দেবে) -->
    <div class="fixed top-[-10%] left-[-10%] w-[50vw] h-[50vw] rounded-full bg-cyan-500/5 blur-[120px] pointer-events-none z-0"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[50vw] h-[50vw] rounded-full bg-indigo-500/5 blur-[120px] pointer-events-none z-0"></div>

    <div class="relative z-10 w-full max-w-md mx-auto p-8 rounded-2xl border border-white/5 bg-white/2 backdrop-blur-2xl shadow-[0_30px_70px_rgba(0,0,0,0.5),inset_0_1px_2px_rgba(255,255,255,0.15)]">
        
        <!-- ব্র্যান্ড হেডার -->
        <div class="mb-8 text-center">
            <span class="text-xs font-bold text-cyan-400 uppercase tracking-widest">Secure Portal</span>
            <h2 class="text-3xl font-extrabold text-white tracking-tight mt-1">Welcome <span class="bg-gradient-to-r from-cyan-400 via-blue-500 to-indigo-400 bg-clip-text text-transparent">Back</span></h2>
            <p class="text-slate-400 text-xs mt-2">Log in to manage your HR operations</p>
        </div>

        <!-- Session Status (লারাভেল লজিক অক্ষত) -->
        <x-auth-session-status class="mb-6 text-sm text-green-400 bg-green-500/10 border border-green-500/20 p-3 rounded-lg" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email Address (লারাভেল লজিক অক্ষত) -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2" />
                <x-text-input id="email" 
                    class="block w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all duration-300" 
                    type="email" 
                    name="email" 
                    :value="old('email')" 
                    placeholder="yourname@example.com"
                    required 
                    autofocus 
                    autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-400" />
            </div>

            <!-- Password (লারাভেল লজিক অক্ষত) -->
            <div>
                <x-input-label for="password" :value="__('Password')" class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2" />
                <x-text-input id="password" 
                    class="block w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all duration-300"
                    type="password"
                    name="password"
                    placeholder="••••••••"
                    required 
                    autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-400" />
            </div>

            <!-- Remember Me (লারাভেল লজিক অক্ষত) -->
            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                    <input id="remember_me" type="checkbox" class="rounded border-white/10 bg-white/5 text-cyan-500 focus:ring-0 focus:ring-offset-0 focus:outline-none h-4 w-4 transition duration-200" name="remember">
                    <span class="ms-2 text-xs font-semibold text-slate-400 group-hover:text-cyan-400 transition-colors duration-300">{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-slate-400 hover:text-cyan-400 transition-colors duration-300" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <!-- Log In Button (লারাভেল লজিক অক্ষত) -->
            <div>
                <x-primary-button class="w-full justify-center bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold py-3.5 px-6 rounded-xl shadow-lg hover:shadow-[0_0_25px_rgba(6,182,212,0.4)] transition-all duration-300 hover:scale-[1.01] active:scale-95 focus:outline-none">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>