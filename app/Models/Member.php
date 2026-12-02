<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'npm',
        'name',
        'address',
        'phone',
        'postal_code',
        'prodi',
        'registered_at',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'is_active'     => 'boolean',
        'registered_at' => 'date',
        'expires_at'    => 'date',
    ];

    public const PRODI_LIST = [
        'S1 Akuntansi',
        'S1 Manajemen',
        'S1 Biokewirausahaan',
        'S1 Sistem Informasi',
        'S1 Teknologi Informasi',
        'S1 Pariwisata',
        'D4 Bisnis Digital',
        'S2 Magister Manajemen',
        'S2 Magister Akuntansi',
    ];

    /**
     * Prodi S2 mendapat masa keanggotaan 2 tahun, lainnya 4 tahun.
     */
    public static function membershipDurationYears(string $prodi): int
    {
        return str_starts_with($prodi, 'S2') ? 2 : 4;
    }

    /**
     * Hitung expires_at otomatis dari registered_at + durasi prodi.
     */
    public static function calculateExpiresAt(string $prodi, Carbon|string $registeredAt): Carbon
    {
        $date = $registeredAt instanceof Carbon ? $registeredAt : Carbon::parse($registeredAt);
        return $date->copy()->addYears(self::membershipDurationYears($prodi));
    }

    /**
     * Cek apakah keanggotaan masih berlaku (belum expired).
     */
    public function isMembershipValid(): bool
    {
        return $this->expires_at->gte(Carbon::today());
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function activeLoans(): HasMany
    {
        return $this->hasMany(Loan::class)->whereIn('status', ['dipinjam', 'terlambat']);
    }

    public function getActiveLoanCountAttribute(): int
    {
        return $this->activeLoans()->count();
    }

    /**
     * Anggota bisa meminjam jika: aktif, keanggotaan belum expired,
     * kurang dari 2 pinjaman aktif, dan tidak ada denda belum bayar.
     */
    public function canBorrow(): bool
    {
        return $this->is_active
            && $this->isMembershipValid()
            && $this->activeLoans()->count() < 2
            && !$this->hasUnpaidFines();
    }

    public function hasUnpaidFines(): bool
    {
        return $this->loans()
            ->whereHas('fine', fn($q) => $q->where('status', 'belum_bayar'))
            ->exists();
    }

    /**
     * Status keanggotaan untuk ditampilkan di UI.
     */
    public function getMembershipStatusAttribute(): string
    {
        if (!$this->is_active) return 'Non-Aktif';
        if (!$this->isMembershipValid()) return 'Kadaluarsa';
        return 'Aktif';
    }
}
