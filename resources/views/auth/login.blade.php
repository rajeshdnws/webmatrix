<x-guest-layout>
    <div class="space-y-8">
        <div class="text-center">
            <p class="text-sm uppercase tracking-[0.3em] text-orange-400">Welcome back</p>
            <h1 class="mt-4 text-3xl font-bold text-white">Log in to your account</h1>
            <p class="mt-3 text-sm text-slate-400">Enter your credentials to access the Rs Orange Tech member dashboard.</p>
        </div>

        <div class="space-y-4">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-slate-200" />
                    <x-text-input id="email" class="block mt-1 w-full rounded-2xl border-slate-700 bg-slate-950 text-white focus:border-orange-500 focus:ring-orange-500" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" :value="__('Password')" class="text-slate-200" />
                    <x-text-input id="password" class="block mt-1 w-full rounded-2xl border-slate-700 bg-slate-950 text-white focus:border-orange-500 focus:ring-orange-500" type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between text-sm text-slate-400">
                    <label for="remember_me" class="inline-flex items-center gap-2">
                        <input id="remember_me" type="checkbox" class="rounded border-slate-700 bg-slate-950 text-orange-500 focus:ring-orange-500" name="remember">
                        {{ __('Remember me') }}
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-orange-400 hover:text-orange-300 transition" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>

                <div class="flex flex-col gap-4">
                    <x-primary-button class="w-full py-3 rounded-2xl bg-orange-500 hover:bg-orange-400">
                        {{ __('Log in') }}
                    </x-primary-button>

                    <p class="text-center text-sm text-slate-400">
                        {{ __('Don\'t have an account?') }} <a href="{{ route('register') }}" class="text-orange-400 hover:text-orange-300 font-semibold">{{ __('Register') }}</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
