<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaystackController extends Controller
{
    // Initiate deposit and generate reference
    public function initiate(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
        ]);

        $user = Auth::user();
        $reference = Str::uuid();

        Deposit::create([
            'user_id' => $user->id,
            'amount' => $request->amount,
            'payment_reference' => $reference,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'reference' => $reference,
            'email' => $user->email,
            'amount' => $request->amount,
        ]);
    }

    // Verify payment from frontend
    public function verify($reference)
    {

        $secretKey = env('PAYSTACK_SECRET_KEY');

        $response = Http::withToken($secretKey)
            ->get("https://api.paystack.co/transaction/verify/{$reference}");

        if ($response->successful() && $response['data']['status'] === 'success') {
            $deposit = Deposit::where('payment_reference', $reference)->first();

            if (!$deposit || $deposit->status === 'success') {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or already processed.',
                ]);
            }

            // Update deposit status
            $deposit->update(['status' => 'success']);

            // Update wallet balance
            $wallet = $deposit->user->wallet;
            $wallet->increment('balance', $deposit->amount);

            //Save transaction
            Transaction::create([
                'user_id' => $deposit->user_id,
                'type' => 'deposit',
                'amount' => $deposit->amount,
                'status' => 'completed',
                'reference' => $reference,
                'balance_before' => $wallet->balance - $deposit->amount,
                'balance_after' => $wallet->balance,
                'description' => 'Wallet funded via Paystack',
            ]);
            return response()->json(['success' => true]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Verification failed.',
        ]);
    }
}
