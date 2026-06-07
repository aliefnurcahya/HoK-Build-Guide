<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <h2 class="text-2xl font-gaming font-extrabold text-white tracking-wide uppercase">Login Command</h2>
        <p class="text-xs font-mono-gaming text-slate-400 mt-1">Access your tactical loadouts and tier lists</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-1">
                <x-input-label for="password" :value="__('Password')" class="mb-0" />
                @if (Route::has('password.request'))
                    <a class="text-2xs font-mono-gaming uppercase tracking-wider text-slate-400 hover:text-brand-neon transition" href="{{ route('password.request') }}">
                        {{ __('Forgot?') }}
                    </a>
                @endif
            </div>
            <x-text-input id="password" class="block w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <input id="remember_me" type="checkbox" class="rounded border-slate-700 bg-slate-900 text-brand-neon focus:ring-0 focus:ring-offset-0 focus:outline-none w-4 h-4 cursor-pointer" name="remember">
                <span class="ms-2 text-2xs font-mono-gaming uppercase tracking-wider text-slate-400 group-hover:text-slate-200 transition">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full py-3">
                {{ __('Enter Platform') }}
            </x-primary-button>
        </div>

        <div class="text-center pt-4 border-t border-white/5 mt-4">
            <span class="text-2xs font-mono-gaming uppercase tracking-wider text-slate-500">New Recruit?</span>
            <a class="ms-2 text-2xs font-mono-gaming uppercase tracking-wider text-brand-neon hover:underline" href="{{ route('register') }}">
                {{ __('Create Account') }}
            </a>
        </div>
    </form>
</x-guest-layout>
