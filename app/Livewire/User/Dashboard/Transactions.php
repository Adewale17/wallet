<?php
namespace App\Livewire\User\Dashboard;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;


class Transactions extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function render()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->latest()
            ->paginate(3);

        return view('livewire.user.dashboard.transactions', [
            'transactions' => $transactions,
        ]);
    }
}
