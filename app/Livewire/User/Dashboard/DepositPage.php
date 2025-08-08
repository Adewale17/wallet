<?php

namespace App\Livewire\User\Dashboard;

use App\Models\Deposit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Livewire\Component;
use Illuminate\Support\Str;


class DepositPage extends Component
{

    public function render()
    {
        return view('livewire.user.dashboard.deposit-page');
    }
}
