<?php
namespace App\Livewire\User\Dashboard;

use App\Models\Transaction;
use Livewire\Component;

class TransferSuccessPage extends Component
{
    public $reference;
    public $transaction;
    public $receiver;

    public function mount($reference)
    {
        $this->transaction = Transaction::where('reference', $reference)->firstOrFail();
        $this->receiver = $this->transaction->type === 'received'
            ? $this->transaction->user
            : null;

    }

    public function render()
    {
        return view('livewire.user.dashboard.transfer-success-page');
    }
}
