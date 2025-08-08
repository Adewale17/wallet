<?php

namespace App\Livewire\User;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class ChangePin extends Component
{

    public $current_pin;
    public $new_pin;
    public $confirm_pin;

    public function mount()
    {
        if (is_null(Auth::user()->transaction_pin)) {
            session()->flash('error', 'Please set your PIN before trying to change it.');
            return redirect()->route('transaction-pin');
        }
    }
    public function updatePin()
    {
        $user = Auth::user();

        $this->validate([
            'current_pin' => 'required|digits:4',
            'new_pin' => 'required|digits:4|different:current_pin',
            'confirm_pin' => 'required|same:new_pin',
        ]);

        if (!Hash::check($this->current_pin, $user->transaction_pin)) {
            return $this->addError('current_pin', 'Current PIN is incorrect.');
        }

        $user->transaction_pin = Hash::make($this->new_pin);
        $user->save();

        session()->flash('success', 'PIN updated successfully!');
        $this->reset(['current_pin', 'new_pin', 'confirm_pin']);
    }
    public function render(
    ) {
        return view('livewire.user.change-pin');
    }
}
