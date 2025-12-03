<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'id_number',
        'id_type',
        'id_document_path',
        'selfie_path',
        'is_verified',
        'verified_at',
        'balance',
        'lender_balance',
        'trust_score',
        'total_loans',
        'successful_repayments',
        'address',
        'date_of_birth',
        'profile_photo',
        'test_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'verified_at' => 'datetime',
        'date_of_birth' => 'date',
        'is_verified' => 'boolean',
        'balance' => 'decimal:2',
        'lender_balance' => 'decimal:2',
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class, 'borrower_id');
    }

    public function lendedLoans()
    {
        return $this->hasMany(Loan::class, 'lender_id');
    }

    public function lenderProfile()
    {
        return $this->hasOne(LenderProfile::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function verifications()
    {
        return $this->hasMany(Verification::class);
    }

    public function givenReviews()
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function receivedReviews()
    {
        return $this->hasMany(Review::class, 'reviewee_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isLender()
    {
        return $this->role === 'lender';
    }

    public function isBorrower()
    {
        return $this->role === 'borrower';
    }
}