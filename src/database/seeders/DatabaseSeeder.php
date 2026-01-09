<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
use App\Models\Meal;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 建立員工
        $employees = [
            // 管理部
            ['emplno' => 'A001', 'emplnm' => '王小明', 'depano' => '100001', 'depanm' => '管理部'],
            ['emplno' => 'A002', 'emplnm' => '李小華', 'depano' => '100001', 'depanm' => '管理部'],
            // 生產部
            ['emplno' => 'B001', 'emplnm' => '張大同', 'depano' => '200001', 'depanm' => '生產部'],
            ['emplno' => 'B002', 'emplnm' => '陳美玲', 'depano' => '200001', 'depanm' => '生產部'],
            ['emplno' => 'B003', 'emplnm' => '林志明', 'depano' => '200001', 'depanm' => '生產部'],
            ['emplno' => 'B004', 'emplnm' => '黃雅惠', 'depano' => '200001', 'depanm' => '生產部'],
            // 品管部
            ['emplno' => 'C001', 'emplnm' => '吳建國', 'depano' => '200002', 'depanm' => '品管部'],
            ['emplno' => 'C002', 'emplnm' => '周淑芬', 'depano' => '200002', 'depanm' => '品管部'],
            // 業務部
            ['emplno' => 'D001', 'emplnm' => '劉俊宏', 'depano' => '300001', 'depanm' => '業務部'],
            ['emplno' => 'D002', 'emplnm' => '蔡佳玲', 'depano' => '300001', 'depanm' => '業務部'],
            // 資訊部
            ['emplno' => 'E001', 'emplnm' => '許文龍', 'depano' => '400001', 'depanm' => '資訊部'],
            ['emplno' => 'E002', 'emplnm' => '鄭雅琪', 'depano' => '400001', 'depanm' => '資訊部'],
            // 訪客（工號以 9 開頭）
            ['emplno' => '9001', 'emplnm' => '外賓帳號', 'depano' => '100001', 'depanm' => '管理部'],
        ];

        foreach ($employees as $emp) {
            Employee::create($emp);
        }

        // 建立系統用戶
        $users = [
            // 超級管理員 (prio = 0)
            ['acc' => 'admin', 'password' => 'admin123', 'prio' => 0, 'emplno' => 'A001'],
            // 部門主管 (prio = 1)
            ['acc' => 'B001', 'password' => '123456', 'prio' => 1, 'emplno' => 'B001'],
            ['acc' => 'D001', 'password' => '123456', 'prio' => 1, 'emplno' => 'D001'],
            // 一般員工 (prio = 2)
            ['acc' => 'A002', 'password' => '123456', 'prio' => 2, 'emplno' => 'A002'],
            ['acc' => 'B002', 'password' => '123456', 'prio' => 2, 'emplno' => 'B002'],
            ['acc' => 'B003', 'password' => '123456', 'prio' => 2, 'emplno' => 'B003'],
            ['acc' => 'C001', 'password' => '123456', 'prio' => 2, 'emplno' => 'C001'],
            ['acc' => 'E001', 'password' => '123456', 'prio' => 2, 'emplno' => 'E001'],
            // 訪客帳號
            ['acc' => '9001', 'password' => '123456', 'prio' => 2, 'emplno' => '9001'],
        ];

        foreach ($users as $user) {
            User::create([
                'acc' => $user['acc'],
                'password' => $user['password'],
                'prio' => $user['prio'],
                'emplno' => $user['emplno'],
            ]);
        }

        // 建立一些測試用的搭伙記錄
        $today = Carbon::today();
        $mealData = [
            ['mdate' => $today->copy()->addDays(1), 'emplno' => 'B001', 'mfee' => '自', 'mtype' => '午', 'mealid' => '葷', 'mealnm' => 1, 'mwhere' => '地下室'],
            ['mdate' => $today->copy()->addDays(1), 'emplno' => 'B002', 'mfee' => '自', 'mtype' => '午', 'mealid' => '素', 'mealnm' => 1, 'mwhere' => '地下室'],
            ['mdate' => $today->copy()->addDays(1), 'emplno' => 'B003', 'mfee' => '加', 'mtype' => '午', 'mealid' => '葷', 'mealnm' => 1, 'mwhere' => '現場'],
            ['mdate' => $today->copy()->addDays(1), 'emplno' => 'B003', 'mfee' => '加', 'mtype' => '晚', 'mealid' => '葷', 'mealnm' => 1, 'mwhere' => '現場'],
            ['mdate' => $today->copy()->addDays(2), 'emplno' => 'C001', 'mfee' => '自', 'mtype' => '午', 'mealid' => '泰', 'mealnm' => 1, 'mwhere' => '地下室'],
        ];

        foreach ($mealData as $meal) {
            Meal::create($meal);
        }

        $this->command->info('測試資料建立完成！');
        $this->command->info('');
        $this->command->info('測試帳號：');
        $this->command->info('  超級管理員: admin / admin123');
        $this->command->info('  部門主管: B001 / 123456');
        $this->command->info('  一般員工: B002 / 123456');
        $this->command->info('  訪客: 9001 / 123456');
    }
}
