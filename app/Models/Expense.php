<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'subcategory_id', 'amount', 'description', 'date', 'status', 'receipt_url', 'payment_method', 'tags'];
    protected $casts = ['tags' => 'json', 'date' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function sharedExpenses(): HasMany
    {
        return $this->hasMany(SharedExpense::class);
    }

    public function scopeByUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByMonth(Builder $query, int $month, int $year): Builder
    {
        return $query->whereYear('date', $year)->whereMonth('date', $month);
    }

    public function scopeByDateRange(Builder $query, $startDate, $endDate): Builder
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', 'completed');
    }

    public function shareWith(User $user, float $amount, ?float $percentage = null, string $splitType = 'amount'): SharedExpense
    {
        return $this->sharedExpenses()->create([
            'user_id' => $user->id,
            'share_amount' => $amount,
            'share_percentage' => $percentage,
            'split_type' => $splitType,
        ]);
    }
}
