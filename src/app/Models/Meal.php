<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Meal extends Model
{
    use HasFactory;

    protected $fillable = [
        'mdate',
        'emplno',
        'mfee',
        'mtype',
        'mealid',
        'mealnm',
        'mwhere',
    ];

    protected function casts(): array
    {
        return [
            'mdate' => 'date',
            'mealnm' => 'integer',
        ];
    }

    // 餐費類型
    const FEE_SELF = '自';      // 自費
    const FEE_OVERTIME = '加';  // 加班
    const FEE_DUTY = '值';      // 值班

    // 餐別
    const TYPE_LUNCH = '午';    // 午餐
    const TYPE_DINNER = '晚';   // 晚餐

    // 餐型
    const MEAL_MEAT = '葷';     // 葷食
    const MEAL_VEGETARIAN = '素'; // 素食
    const MEAL_THAI = '泰';     // 泰餐

    // 地點
    const LOCATIONS = ['地下室', '現場', '宿舍', '虎溪廠', '虎溪宿舍', '守衛室'];

    /**
     * 關聯員工
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'emplno', 'emplno');
    }

    /**
     * 取得餐費類型中文
     */
    public function getFeeNameAttribute(): string
    {
        return match($this->mfee) {
            self::FEE_SELF => '自費',
            self::FEE_OVERTIME => '加班',
            self::FEE_DUTY => '值班',
            default => $this->mfee,
        };
    }

    /**
     * 取得餐別中文
     */
    public function getTypeNameAttribute(): string
    {
        return match($this->mtype) {
            self::TYPE_LUNCH => '午餐',
            self::TYPE_DINNER => '晚餐',
            default => $this->mtype,
        };
    }

    /**
     * 取得餐型中文
     */
    public function getMealNameAttribute(): string
    {
        return match($this->mealid) {
            self::MEAL_MEAT => '葷食',
            self::MEAL_VEGETARIAN => '素食',
            self::MEAL_THAI => '泰餐',
            default => $this->mealid,
        };
    }

    /**
     * 檢查是否可以申請搭伙（根據時間限制）
     */
    public static function canOrderForDate(Carbon $date, string $mealType): bool
    {
        $now = Carbon::now('Asia/Taipei');
        $today = Carbon::today('Asia/Taipei');

        // 如果是過去的日期，不能申請
        if ($date->lt($today)) {
            return false;
        }

        // 如果是今天
        if ($date->eq($today)) {
            $lunchDeadline = $today->copy()->setTime(9, 30);
            $dinnerDeadline = $today->copy()->setTime(14, 30);

            if ($mealType === self::TYPE_LUNCH) {
                return $now->lt($lunchDeadline);
            } else {
                return $now->lt($dinnerDeadline);
            }
        }

        // 未來日期都可以
        return true;
    }

    /**
     * 取得今日可用的餐別
     */
    public static function getAvailableMealTypes(): array
    {
        $now = Carbon::now('Asia/Taipei');
        $today = Carbon::today('Asia/Taipei');

        $lunchDeadline = $today->copy()->setTime(9, 30);
        $dinnerDeadline = $today->copy()->setTime(14, 30);

        $types = [];

        if ($now->lt($lunchDeadline)) {
            $types[] = self::TYPE_LUNCH;
        }
        if ($now->lt($dinnerDeadline)) {
            $types[] = self::TYPE_DINNER;
        }

        return $types;
    }

    /**
     * 查詢日期範圍
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('mdate', [$startDate, $endDate]);
    }

    /**
     * 查詢特定部門
     */
    public function scopeByDepartment($query, string $depanoPrefix)
    {
        return $query->whereHas('employee', function ($q) use ($depanoPrefix) {
            $q->whereRaw("LEFT(depano, 3) = ?", [$depanoPrefix]);
        });
    }
}
