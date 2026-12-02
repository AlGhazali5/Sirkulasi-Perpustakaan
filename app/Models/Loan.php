<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Loan extends Model
{
    protected $fillable = [
        'loan_code',
        'member_id',
        'book_copy_id',
        'user_id',
        'loan_date',
        'due_date',
        'return_date',
        'extension_count',
        'status',
        'notes',
    ];

    protected $casts = [
        'loan_date'  => 'date',
        'due_date'   => 'date',
        'return_date'=> 'date',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function bookCopy(): BelongsTo
    {
        return $this->belongsTo(BookCopy::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function fine(): HasOne
    {
        return $this->hasOne(Fine::class);
    }

    /**
     * Berapa hari terlambat dari due_date hingga hari ini (atau return_date).
     */
    public function getLateDaysAttribute(): int
    {
        $compareDate = $this->return_date ?? Carbon::today();
        if ($compareDate->lte($this->due_date)) {
            return 0;
        }
        return (int) $this->due_date->diffInDays($compareDate);
    }

    /**
     * Total denda yang harus dibayar.
     */
    public function getTotalFineAttribute(): int
    {
        return $this->late_days * 500;
    }

    public function isOverdue(): bool
    {
        return $this->status !== 'dikembalikan' && Carbon::today()->gt($this->due_date);
    }

    public function canExtend(): bool
    {
        return $this->status === 'dipinjam' && !$this->isOverdue();
    }

    /**
     * Generate loan code: PJM-YYYYMMDD-XXXX
     */
    public static function generateCode(): string
    {
        $date  = now()->format('Ymd');
        $count = self::whereDate('created_at', today())->count() + 1;
        return 'PJM-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
