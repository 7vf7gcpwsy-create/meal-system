<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // 權限常數
    const ROLE_ADMIN = 0;    // 超級管理員
    const ROLE_MANAGER = 1;  // 部門主管
    const ROLE_EMPLOYEE = 2; // 一般員工

    protected $fillable = [
        'acc',
        'password',
        'prio',
        'emplno',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'prio' => 'integer',
        ];
    }

    /**
     * 關聯員工資料
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'emplno', 'emplno');
    }

    /**
     * 是否為超級管理員
     */
    public function isAdmin(): bool
    {
        return $this->prio === self::ROLE_ADMIN;
    }

    /**
     * 是否為部門主管
     */
    public function isManager(): bool
    {
        return $this->prio === self::ROLE_MANAGER;
    }

    /**
     * 是否為一般員工
     */
    public function isEmployee(): bool
    {
        return $this->prio === self::ROLE_EMPLOYEE;
    }

    /**
     * 取得部門編號
     */
    public function getDepartmentCode(): ?string
    {
        return $this->employee?->depano;
    }
}
