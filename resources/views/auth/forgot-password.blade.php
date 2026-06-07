<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-gaming font-extrabold text-white tracking-wide uppercase">Recover Password</h2>
        <p class="text-xs font-mono-gaming text-slate-400 mt-2 leading-relaxed">
            {{ __('Forgot your password? Enter your email address below, and we will transmit a secure reset link to your coordinates.') }}
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-primary-button class="w-full py-3">
                {{ __('Send Reset Link') }}
            </x-primary-button>
        </div>

        <div class="text-center pt-4 border-t border-white/5 mt-4">
            <a class="text-2xs font-mono-gaming uppercase tracking-wider text-slate-400 hover:text-brand-neon hover:underline" href="{{ route('login') }}">
                {{ __('Back to login') }}
            </a>
        </div>
    </form>
</x-guest-layout>
