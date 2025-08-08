<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md mx-auto mt-10 border border-purple-200">
    <h2 class="text-2xl font-bold text-center text-purple-700 mb-6">Create an Account</h2>

    <form wire:submit="register" class="space-y-5">
        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Full Name')" class="text-purple-700" />
            <x-text-input wire:model="name" id="name" type="text" name="name"
                class="w-full mt-1 rounded-xl border-purple-300 focus:border-purple-500 focus:ring-purple-500"
                required autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-1 text-sm text-red-500" />
        </div>

        <!-- Email -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-purple-700" />
            <x-text-input wire:model="email" id="email" type="email" name="email"
                class="w-full mt-1 rounded-xl border-purple-300 focus:border-purple-500 focus:ring-purple-500"
                required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-sm text-red-500" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="text-purple-700" />
            <x-text-input wire:model="password" id="password" type="password" name="password"
                class="w-full mt-1 rounded-xl border-purple-300 focus:border-purple-500 focus:ring-purple-500"
                required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-sm text-red-500" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-purple-700" />
            <x-text-input wire:model="password_confirmation" id="password_confirmation" type="password"
                name="password_confirmation"
                class="w-full mt-1 rounded-xl border-purple-300 focus:border-purple-500 focus:ring-purple-500"
                required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-sm text-red-500" />
        </div>

        <!-- Footer -->
        <div class="flex flex-col md:flex-row items-center justify-between pt-4">
            <a href="{{ route('login') }}"
                class="text-sm text-gray-600 hover:text-purple-600 transition duration-200 underline">
                Already registered?
            </a>

            <x-primary-button class="mt-3 md:mt-0 md:ml-4 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-xl">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</div>
