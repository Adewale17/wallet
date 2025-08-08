<?php

namespace App\Livewire\User;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class TransactionPin extends Component
{

    public $pin;
    public $pin_confirmation;

    protected $rules = [
        'pin' => 'required|digits:4|confirmed',
        'pin_confirmation' => 'required',
    ];
    public function save()
    {
        $this->validate();
        $user = Auth::user();
        $user->transaction_pin = Hash::make($this->pin);
        $user->save();

        session()->flash('success', 'Transaction PIN set successfully!');

    }
    public function render()
    {
        return view('livewire.user.transaction-pin');
    }
}
