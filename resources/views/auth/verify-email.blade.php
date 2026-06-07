<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-gaming font-extrabold text-white tracking-wide uppercase">Verify Email</h2>
        <p class="text-xs font-mono-gaming text-slate-400 mt-2 leading-relaxed">
            {{ __('Thanks for signing up! Before gaining full access, please verify your email address by clicking the transmission link we sent to your address. If you did not receive it, we will transmit another.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-5 p-3 rounded-lg bg-emerald-950/40 border border-emerald-500/25 text-emerald-400 font-mono-gaming text-2xs">
            {{ __('A new verification link has been transmitted to your email address.') }}
        </div>
    @endif

    <div class="space-y-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <div>
                <x-primary-button class="w-full py-3">
                    {{ __('Resend Verification') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center pt-2">
            @csrf
            <button type="submit" class="text-2xs font-mono-gaming uppercase tracking-wider text-slate-400 hover:text-brand-neon transition hover:underline">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
