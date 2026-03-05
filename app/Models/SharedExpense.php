<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SharedExpense extends Model
{
    use HasFactory;

    protected $fillable = ['expense_id', 'user_id', 'share_amount', 'share_percentage', 'split_type', 'status', 'acknowledged_at', 'notes'];
    protected $casts = ['acknowledged_at' => 'datetime'];

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class);
    }

    public function sharedWithUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeAcknowledged(Builder $query): Builder
    {
        return $query->where('status', 'acknowledged');
    }

    public function acknowledge(): void
    {
        $this->update([
            'status' => 'acknowledged',
            'acknowledged_at' => now(),
        ]);
    }
}
