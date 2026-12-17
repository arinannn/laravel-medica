<?php

use App\Concerns\ProfileValidationRules;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Настройки профиля')] class extends Component {
    use ProfileValidationRules;
    public string $lastname = '';
    public string $firstname = '';
    public ?string $middlename = null;
    public string $tel = '';
    public string $email = '';


    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->fill(Auth::user()->only(['lastname', 'firstname', 'middlename', 'tel', 'email']));
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        if (config('fortify.lowercase_usernames')) {
            $this->email = Str::lower($this->email);
        }

        $digits = preg_replace('/\D/', '', $this->tel);
        if (strlen($digits) === 11 && in_array($digits[0], ['7', '8'], true)) {
            $this->tel = '+7 ('.substr($digits, 1, 3).') '.substr($digits, 4, 3).'-'.substr($digits, 7, 2).'-'.substr($digits, 9, 2);
        }
        $validated = $this->validate($this->profileRules($user->id));

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        Flux::toast(variant: 'success', text: __('Profile updated.'));
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Profile settings') }}</flux:heading>

    <x-pages::settings.layout :heading="__('Profile')" :subheading="__('Update your name and email address')">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <flux:input wire:model="lastname" label="Фамилия" type="text" required autofocus autocomplete="family-name" />
            <flux:input wire:model="firstname" label="Имя" type="text" required autocomplete="given-name" />
            <flux:input wire:model="middlename" label="Отчество" type="text" autocomplete="additional-name" />
            <flux:input wire:model.blur="tel" data-phone-mask inputmode="tel" maxlength="18" placeholder="+7 (999) 999-99-99" label="Телефон" type="tel" required autocomplete="tel" />

            <div>
                <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />

            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full" data-test="update-profile-button">
                        {{ __('Save') }}
                    </flux:button>
                </div>

            </div>
        </form>

        <livewire:pages::settings.delete-user-form />
    </x-pages::settings.layout>
</section>