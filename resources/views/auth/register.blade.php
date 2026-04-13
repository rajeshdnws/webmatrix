<x-guest-layout>
    <div class="space-y-8">
        <div class="text-center">
            <p class="text-sm uppercase tracking-[0.3em] text-orange-400">Join RS Orange Tech</p>
            <h1 class="mt-4 text-3xl font-bold text-white">Create your account</h1>
            <p class="mt-3 text-sm text-slate-400">Sign up to start using the analytics and site performance tools.</p>
        </div>

        <div class="space-y-4">
            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <div>
                    <x-input-label for="name" :value="__('Name')" class="text-slate-200" />
                    <x-text-input id="name" class="block mt-1 w-full rounded-2xl border-slate-700 bg-slate-950 text-white focus:border-orange-500 focus:ring-orange-500" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-slate-200" />
                    <x-text-input id="email" class="block mt-1 w-full rounded-2xl border-slate-700 bg-slate-950 text-white focus:border-orange-500 focus:ring-orange-500" type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" :value="__('Password')" class="text-slate-200" />
                    <x-text-input id="password" class="block mt-1 w-full rounded-2xl border-slate-700 bg-slate-950 text-white focus:border-orange-500 focus:ring-orange-500" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-slate-200" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-2xl border-slate-700 bg-slate-950 text-white focus:border-orange-500 focus:ring-orange-500" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="flex flex-col gap-4">
                    <x-primary-button class="w-full py-3 rounded-2xl bg-orange-500 hover:bg-orange-400">
                        {{ __('Register') }}
                    </x-primary-button>

                    <p class="text-center text-sm text-slate-400">
                        {{ __('Already registered?') }} <a href="{{ route('login') }}" class="text-orange-400 hover:text-orange-300 font-semibold">{{ __('Log in') }}</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
