<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;

new #[Layout('components.layouts.auth')] class extends Component {
    use WithFileUploads;

    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $gender = '';
    public ?string $default_delivery_address = null;
    public ?string $nif = null;
    public $photo = null;

    public ?string $default_payment_type = null;
    public ?string $default_payment_reference = null;

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'gender' => ['required', 'in:M,F'],
            'default_delivery_address' => ['nullable', 'string', 'max:255'],
            'nif' => ['nullable', 'digits:9'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'default_payment_type' => ['nullable', 'in:visa,paypal,mbway'],
            'default_payment_reference' => ['nullable', 'string', 'max:255'],
        ]);

        // Mapear para os valores do ENUM do banco
        $map = [
            'visa' => 'Visa',
            'paypal' => 'PayPal',
            'mbway' => 'MB WAY',
        ];
        $validated['default_payment_type'] = $map[strtolower($validated['default_payment_type'])] ?? null;

        $validated['password'] = Hash::make($validated['password']);
        $validated['type'] = 'pending_member';

        if ($this->photo) {
            $validated['photo'] = $this->photo->store('photos', 'public');
        }

        $user = User::create($validated);

        event(new Registered($user));
        Auth::login($user);

        $this->redirectIntended(route('verification.notice', absolute: false), navigate: true);
    }

    public function render(): string
    {
        return <<<'blade'
<div class="space-y-6">
    <x-auth-header :title="__('Create an account')" :description="__('Enter your details below to create your account')" />
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="register" class="flex flex-col gap-6" enctype="multipart/form-data">
        <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus autocomplete="name" :placeholder="__('Full name')" />

        <flux:select wire:model="gender" :label="__('Gender')" required>
            <option value="">-- {{ __('Select') }} --</option>
            <option value="M">{{ __('Male') }}</option>
            <option value="F">{{ __('Female') }}</option>
        </flux:select>

        <flux:input wire:model="email" :label="__('Email address')" type="email" required autocomplete="email" placeholder="email@example.com" />

        <flux:input wire:model="password" :label="__('Password')" type="password" required autocomplete="new-password" :placeholder="__('Password')" viewable />

        <flux:input wire:model="password_confirmation" :label="__('Confirm password')" type="password" required autocomplete="new-password" :placeholder="__('Confirm password')" viewable />

        <flux:input wire:model="default_delivery_address" :label="__('Delivery Address')" type="text" autocomplete="street-address" :placeholder="__('Optional address')" />

        <flux:input wire:model="nif" :label="__('NIF')" type="text" maxlength="9" pattern="\d{9}" :placeholder="__('Optional NIF')" />

        <flux:input wire:model="photo" :label="__('Profile Photo')" type="file" accept="image/*" />

        <flux:select wire:model="default_payment_type" :label="__('Preferred Payment Method')">
            <option value="">-- {{ __('Select') }} --</option>
            <option value="visa">Visa</option>
            <option value="paypal">PayPal</option>
            <option value="mbway">MB WAY</option>
        </flux:select>

        <flux:input
            wire:model="default_payment_reference"
            :label="__('Payment Reference')"
            type="text"
            :placeholder="__('Card number / PayPal email / MB WAY number')"
        />

        <div class="flex items-center justify-end">
            <flux:button type="submit" variant="primary" class="w-full">
                {{ __('Create account') }}
            </flux:button>
        </div>
    </form>

    <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
        {{ __('Already have an account?') }}
        <flux:link :href="route('login')" wire:navigate>{{ __('Log in') }}</flux:link>
    </div>

    <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400 mt-2">
        {{ __('Want to browse without an account?') }}
        <flux:link :href="route('products.index')" wire:navigate>{{ __('Enter anonymously') }}</flux:link>
    </div>
</div>
blade;
    }
};
