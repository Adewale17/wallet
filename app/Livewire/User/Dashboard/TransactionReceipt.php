<?php

namespace App\Livewire\User\Dashboard;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\User;

class TransactionReceipt extends Component
{
    public $transaction;
    public $receiver;

    public function mount($id)
    {
        $this->transaction = Transaction::findOrFail($id);
        $this->receiver = User::find($this->transaction->receiver_id);
    }

    public function render()
    {
        return view('livewire.user.dashboard.transaction-receipt');
    }
}
