<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'account_number',
        'password',
        'transaction_pin',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted()
    {
        static::creating(function ($user) {
            $user->account_number = self::generateAccountNumber();
        });

        static::created(function ($user) {
            $user->wallet()->create([
                'balance' => 0.00,
            ]);
        });
    }



    public static function generateAccountNumber()
    {
        do {
            $accountNumber = '10' . mt_rand(100000000, 999999999); // e.g., starts with '10' and has 11 digits
        } while (self::where('account_number', $accountNumber)->exists());

        return $accountNumber;
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }
    public function deposits()
    {
        return $this->hasMany(Deposit::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
