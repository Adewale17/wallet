<?php

namespace App\Livewire\User\Dashboard;

use App\Models\Notification;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Notifications\MoneyReceived;


class TransferPage extends Component
{
    public $amount;
    public $account_number;
    public $receiver_name;
    public $pin;

    public function updatedAccountNumber()
    {
        if (strlen($this->account_number) === 11) {
            $receiver = User::where('account_number', $this->account_number)->first();
            if ($receiver) {
                $this->receiver_name = $receiver->name;
            } else {
                $this->receiver_name = null;
                $this->addError('account_number', 'Account number not found.');
            }
        }
    }

    public function transfer()
    {
        $this->validate([
            'amount' => 'required|numeric|min:1',
            'account_number' => 'required|digits:11|exists:users,account_number',
            'pin' => 'required|digits:4',
        ]);

        $sender = Auth::user();

        // Check if sending to self
        if ($sender->account_number === $this->account_number) {
            $this->addError('account_number', 'You cannot transfer to yourself.');
            return;
        }

        // Check PIN
        if (!$sender->transaction_pin || !password_verify($this->pin, $sender->transaction_pin)) {
            $this->addError('pin', 'Invalid transaction PIN.');
            return;
        }

        $receiver = User::where('account_number', $this->account_number)->first();

        // Check balance
        $senderWallet = $sender->wallet;
        $receiverWallet = $receiver->wallet;

        if ($senderWallet->balance < $this->amount) {
            $this->addError('amount', 'Insufficient balance.');
            return;
        }

        // Perform Transfer
        $balanceBefore = $senderWallet->balance;

        $senderWallet->decrement('balance', $this->amount);
        $receiverWallet->increment('balance', $this->amount);

        // Record sender transaction
        Transaction::create([
            'user_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'type' => 'transfer',
            'amount' => $this->amount,
            'status' => 'completed',
            'reference' => uniqid('TRX_'),
            'balance_before' => $balanceBefore,
            'balance_after' => $senderWallet->balance,
            'description' => 'Transfer to ' . $receiver->name,
        ]);

        // Record receiver transaction
        $receiverTransaction = Transaction::create([
            'user_id' => $receiver->id,
            'receiver_id' => $sender->id,
            'type' => 'received',
            'amount' => $this->amount,
            'status' => 'completed',
            'reference' => uniqid('RCV_'),
            'balance_before' => $receiverWallet->balance - $this->amount,
            'balance_after' => $receiverWallet->balance,
            'description' => 'Received from ' . $sender->name,
        ]);

        $recipient = User::find($receiver->id); // ID of the user receiving the money
        $senderName = Auth::user()->name;    // Or however you get the sender's name
        $amount = $this->amount;            // Or however you get the amount

        $recipient->notify(new MoneyReceived($amount, $senderName));
        return redirect()->route('transfer.success', ['reference' => $receiverTransaction->reference]);

    }

    public function render()
    {
        return view('livewire.user.dashboard.transfer-page');
    }
}
