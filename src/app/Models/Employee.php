<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'emplno',
        'emplnm',
        'depano',
        'depanm',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * 關聯用戶帳號
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'emplno', 'emplno');
    }

    /**
     * 關聯搭伙記錄
     */
    public function meals(): HasMany
    {
        return $this->hasMany(Meal::class, 'emplno', 'emplno');
    }

    /**
     * 取得部門代碼（前三碼）
     */
    public function getDepartmentPrefixAttribute(): string
    {
        return substr($this->depano, 0, 3);
    }

    /**
     * 是否為訪客（工號以 9 開頭）
     */
    public function isGuest(): bool
    {
        return str_starts_with($this->emplno, '9');
    }

    /**
     * 查詢同部門員工
     */
    public function scopeSameDepartment($query, string $depanoPrefix)
    {
        return $query->whereRaw("LEFT(depano, 3) = ?", [$depanoPrefix]);
    }

    /**
     * 只查詢在職員工
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
