<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'paid_at' => 'date',
            'amount' => 'integer',
        ];
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->payment_type) {
            'dp' => 'Uang Muka (DP)',
            'angsuran' => 'Angsuran',
            'denda' => 'Denda',
            default => 'Lainnya',
        };
    }

    public function getMethodLabelAttribute(): ?string
    {
        return match ($this->method) {
            'tunai' => 'Tunai',
            'transfer' => 'Transfer Bank',
            'va' => 'Virtual Account',
            'ewallet' => 'E-Wallet',
            default => $this->method ? 'Lainnya' : null,
        };
    }
}
