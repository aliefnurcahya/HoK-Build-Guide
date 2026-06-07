<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-gaming font-extrabold text-white tracking-wide uppercase">Security Verification</h2>
        <p class="text-xs font-mono-gaming text-slate-400 mt-2 leading-relaxed">
            {{ __('This is a secure area of the platform. Please confirm your identity password before proceeding.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <x-primary-button class="w-full py-3">
                {{ __('Confirm Code') }}
            </x-primary-button>
        </div>

        <div class="text-center pt-4 border-t border-white/5 mt-4">
            <a class="text-2xs font-mono-gaming uppercase tracking-wider text-slate-400 hover:text-brand-neon hover:underline" href="{{ route('home') }}">
                {{ __('Cancel') }}
            </a>
        </div>
    </form>
</x-guest-layout>
