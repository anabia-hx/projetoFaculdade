<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;

new class extends Component {
    use WithFileUploads;

    public string $name = '';
    public string $email = '';
    public ?string $default_delivery_address = null;
    public ?string $nif = null;
    public ?string $default_payment_type = null;
    public ?string $default_payment_reference = null;
    public $photo = null;
    public $newPhoto = null;

    public function mount(): void
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->default_delivery_address = $user->default_delivery_address;
        $this->nif = $user->nif;
        $this->default_payment_type = $user->default_payment_type;
        $this->default_payment_reference = $user->default_payment_reference;
        $this->photo = $user->photo;
    }

    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        // ✅ Fix payment type format to match the database ENUM
        $formattedPaymentType = match (strtolower($this->default_payment_type)) {
            'visa' => 'Visa',
            'paypal' => 'PayPal',
            'mb way' => 'MB WAY',
            default => null,  // If the value is not valid, set it to null
        };

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'default_delivery_address' => ['nullable', 'string', 'max:255'],
            'nif' => ['nullable', 'digits:9'],
            'default_payment_type' => ['nullable', 'in:visa,paypal,mbway'],
            'default_payment_reference' => ['nullable', 'string', 'max:255'],
            'newPhoto' => ['nullable', 'image', 'max:2048'],
        ]);

        // Update the payment type with the formatted value
        $this->default_payment_type = $formattedPaymentType;

        if ($this->newPhoto) {
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            $user->photo = $this->newPhoto->store('photos', 'public');
        }

        // Fill the user with validated data
        $user->fill($validated);

        // Check if the email was changed and reset the email verification
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();
        $this->photo = $user->photo;

        // Dispatch the profile update event
        $this->dispatch('profile-updated', name: $user->name);
    }

    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));
            return;
        }

        $user->sendEmailVerificationNotification();
        Session::flash('status', 'verification-link-sent');
    }
};
?>


<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Profile')" :subheading="__('Update your personal details')">
        <!-- Message for Employees -->
        @if (auth()->user()->type == 'employee')
            <div class="text-red-500 font-medium">
                {{ __('You cannot edit your profile.') }}
            </div>
        @endif

        <form wire:submit.prevent="updateProfileInformation" class="my-6 w-full space-y-6" enctype="multipart/form-data">
            <!-- Profile Picture -->
            @if (auth()->user()->type == 'member' || auth()->user()->type == 'board')
                <div class="flex items-center gap-4">
                    @if (!empty($photo)) <!-- Check if photo exists -->
                        <img src="{{ asset('storage/' . $photo) }}" alt="Profile photo" class="w-24 h-24 rounded-full object-cover">
                    @else
                        <div class="w-24 h-24 bg-zinc-300 rounded-full flex items-center justify-center text-zinc-600">No Photo</div>
                    @endif

                    <div class="w-full">
                        <flux:input wire:model="newPhoto" type="file" accept="image/*" :label="__('New Profile Photo')" />
                    </div>
                </div>
            @endif

            <!-- Name -->
            @if (auth()->user()->type == 'member' || auth()->user()->type == 'board')
                <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus autocomplete="name" />
            @else
                <flux:input wire:model="name" :label="__('Name')" type="text" disabled />
            @endif

            <!-- Email -->
            @if (auth()->user()->type == 'member' || auth()->user()->type == 'board')
                <flux:input wire:model="email" :label="__('Email address')" type="email" required autocomplete="email" />
            @else
                <flux:input wire:model="email" :label="__('Email address')" type="email" disabled />
            @endif

            <!-- Email Verification -->
            @if (auth()->user()->type == 'member' || auth()->user()->type == 'board')
                @if (auth()->user() instanceof Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                    <div>
                        <flux:text class="mt-4">
                            {{ __('Your email address is unverified.') }}
                            <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification">
                                {{ __('Click here to re-send the verification email.') }}
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </flux:text>
                        @endif
                    </div>
                @endif
            @endif

            <!-- Delivery Address -->
            @if (auth()->user()->type == 'member' || auth()->user()->type == 'board')
                <flux:input wire:model="default_delivery_address" :label="__('Delivery Address')" type="text" autocomplete="address-line1" />
            @else
                <flux:input wire:model="default_delivery_address" :label="__('Delivery Address')" type="text" disabled />
            @endif

            <!-- NIF -->
            @if (auth()->user()->type == 'member' || auth()->user()->type == 'board')
                <flux:input wire:model="nif" :label="__('NIF')" type="text" maxlength="9" pattern="\d{9}" />
            @else
                <flux:input wire:model="nif" :label="__('NIF')" type="text" maxlength="9" pattern="\d{9}" disabled />
            @endif

            <!-- Payment Method -->
            <div class="mb-4">
                <label for="payment_type" class="block font-medium mb-1">Change Preferred Payment Method</label>
                <select 
                    name="payment_type" 
                    id="payment_type" 
                    class="w-full border rounded p-2 @error('payment_type') border-red-500 text-red-600 @enderror" 
                    wire:model="default_payment_type" 
                    required>
                    <option value="">Select method</option>
                    <option value="visa" {{ old('payment_type', $default_payment_type) == 'visa' ? 'selected' : '' }}>Visa</option>
                    <option value="paypal" {{ old('payment_type', $default_payment_type) == 'paypal' ? 'selected' : '' }}>PayPal</option>
                    <option value="mb way" {{ old('payment_type', $default_payment_type) == 'mb way' ? 'selected' : '' }}>MB WAY</option>
                </select>

                @error('payment_type')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Current Payment Type -->
            <div class="mb-4">
                <label for="current_payment_type" class="block font-medium mb-1">Current Payment Method</label>
                <input 
                    type="text" 
                    id="current_payment_type" 
                    class="w-full border rounded p-2 bg-gray-100 text-gray-600" 
                    value="{{ $default_payment_type }}" 
                    disabled
                >
            </div>

            <!-- Payment Reference -->
            @if (auth()->user()->type == 'member' || auth()->user()->type == 'board')
                <flux:input wire:model="default_payment_reference" :label="__('Payment Reference')" type="text" placeholder="Card / Email / Phone" />
            @else
                <flux:input wire:model="default_payment_reference" :label="__('Payment Reference')" type="text" disabled />
            @endif

            <!-- Save Button -->
            @if (auth()->user()->type == 'member' || auth()->user()->type == 'board')
                <div class="flex items-center gap-4">
                    <flux:button variant="primary" type="submit" class="w-full">
                        {{ __('Save') }}
                    </flux:button>

                    <x-action-message class="me-3" on="profile-updated">
                        {{ __('Saved.') }}
                    </x-action-message>
                </div>
            @endif
        </form>

        <livewire:settings.delete-user-form />
    </x-settings.layout>
</section>
