<x-layouts::auth :title="__('Регистрация')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Регистрация в MedLine')" :description="__('Заполните данные, чтобы записываться к врачу')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf
            <!-- Name -->
            <flux:input
                name="lastname"
                label="Фамилия"
                :value="old('lastname')"
                type="text"
                required
                autofocus
                autocomplete="family-name" />
            <flux:input
                name="firstname"
                label="Имя"
                :value="old('firstname')"
                type="text"
                required
                autofocus
                autocomplete="given-name" />

            <flux:input
                name="middlename"
                label="Отчество"
                :value="old('middlename')"
                type="text"

                autofocus
                autocomplete="additional-name" />

            <flux:input
                name="tel"
                data-phone-mask inputmode="tel" placeholder="+7 (999) 999-99-99" maxlength="18" pattern="\+7 \([0-9]{3}\) [0-9]{3}-[0-9]{2}-[0-9]{2}"
                label="Телефон"
                :value="old('tel')"
                type="tel"
                required
                autofocus
                autocomplete="tel" />

            <flux:input
                name="login"
                label="Логин"
                :value="old('login')"
                type="text"
                required
                autofocus
                autocomplete="username" />



            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com" />

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Password')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('Confirm password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Confirm password')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                    {{ __('Create account') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Already have an account?') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('Log in') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>