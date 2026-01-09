<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Meal;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * 管理員首頁 (對應 meals-today.php)
     */
    public function dashboard()
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        // 取得今日和明日的搭伙統計
        $todayMeals = Meal::with('employee')
            ->whereDate('mdate', $today)
            ->get();

        $tomorrowMeals = Meal::with('employee')
            ->whereDate('mdate', $tomorrow)
            ->get();

        return view('admin.dashboard', compact('todayMeals', 'tomorrowMeals', 'today', 'tomorrow'));
    }

    /**
     * 指定搭伙頁面 (對應 adminprod.php)
     */
    public function assignMeal()
    {
        $employees = Employee::active()->orderBy('emplno')->get();
        return view('admin.assign-meal', compact('employees'));
    }

    /**
     * 儲存指定搭伙
     */
    public function storeMeal(Request $request)
    {
        $request->validate([
            'mdate' => 'required|date',
            'emplno' => 'required|exists:employees,emplno',
            'mfee' => 'required|in:自,加,值',
            'mtype' => 'required|in:午,晚',
            'mealid' => 'required|in:葷,素,泰',
            'mealnm' => 'required|integer|min:1|max:9',
            'mwhere' => 'required|in:地下室,現場,宿舍,虎溪廠,虎溪宿舍,守衛室',
        ]);

        Meal::updateOrCreate(
            [
                'mdate' => $request->mdate,
                'emplno' => $request->emplno,
                'mtype' => $request->mtype,
            ],
            [
                'mfee' => $request->mfee,
                'mealid' => $request->mealid,
                'mealnm' => $request->mealnm,
                'mwhere' => $request->mwhere,
            ]
        );

        return redirect()->route('admin.dashboard')
            ->with('success', '搭伙資料已儲存');
    }

    /**
     * 批次搭伙頁面
     */
    public function batchMeal()
    {
        $employees = Employee::active()->orderBy('emplno')->get();
        return view('admin.batch-meal', compact('employees'));
    }

    /**
     * 處理批次搭伙
     */
    public function storeBatchMeal(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'emplno' => 'required|exists:employees,emplno',
            'mfee' => 'required|in:自,加,值',
            'mtype' => 'required|in:午,晚',
            'mealid' => 'required|in:葷,素,泰',
            'mealnm' => 'required|integer|min:1|max:9',
            'mwhere' => 'required|in:地下室,現場,宿舍,虎溪廠,虎溪宿舍,守衛室',
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $count = 0;

        while ($startDate->lte($endDate)) {
            Meal::updateOrCreate(
                [
                    'mdate' => $startDate->toDateString(),
                    'emplno' => $request->emplno,
                    'mtype' => $request->mtype,
                ],
                [
                    'mfee' => $request->mfee,
                    'mealid' => $request->mealid,
                    'mealnm' => $request->mealnm,
                    'mwhere' => $request->mwhere,
                ]
            );
            $count++;
            $startDate->addDay();
        }

        return redirect()->route('admin.dashboard')
            ->with('success', "已成功新增 {$count} 筆搭伙資料");
    }

    /**
     * 止伙查詢頁面
     */
    public function cancelMeal()
    {
        $employees = Employee::active()->orderBy('emplno')->get();
        return view('admin.cancel-meal', compact('employees'));
    }

    /**
     * 查詢搭伙記錄（用於止伙）
     */
    public function searchMeals(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $query = Meal::with('employee')
            ->whereBetween('mdate', [$request->start_date, $request->end_date]);

        if ($request->emplno) {
            $query->where('emplno', $request->emplno);
        }

        $meals = $query->orderBy('mdate')->orderBy('emplno')->get();
        $employees = Employee::active()->orderBy('emplno')->get();

        return view('admin.cancel-meal', compact('meals', 'employees'))
            ->with('search', $request->all());
    }

    /**
     * 刪除搭伙記錄
     */
    public function deleteMeal(Meal $meal)
    {
        $meal->delete();
        return back()->with('success', '搭伙記錄已刪除');
    }

    /**
     * 批次止伙
     */
    public function batchDeleteMeal(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'emplno' => 'required|exists:employees,emplno',
        ]);

        $count = Meal::whereBetween('mdate', [$request->start_date, $request->end_date])
            ->where('emplno', $request->emplno)
            ->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', "已刪除 {$count} 筆搭伙資料");
    }

    /**
     * 搭伙統計報表
     */
    public function report(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->toDateString();

        $meals = Meal::with('employee')
            ->whereBetween('mdate', [$startDate, $endDate])
            ->orderBy('mdate')
            ->orderBy('emplno')
            ->get();

        return view('admin.report', compact('meals', 'startDate', 'endDate'));
    }

    /**
     * 員工管理
     */
    public function employees()
    {
        $employees = Employee::orderBy('depano')->orderBy('emplno')->get();
        return view('admin.employees', compact('employees'));
    }

    /**
     * 新增員工頁面
     */
    public function createEmployee()
    {
        return view('admin.employee-form');
    }

    /**
     * 儲存新員工
     */
    public function storeEmployee(Request $request)
    {
        $request->validate([
            'emplno' => 'required|string|max:20|unique:employees,emplno',
            'emplnm' => 'required|string|max:50',
            'depano' => 'required|string|max:20',
            'depanm' => 'required|string|max:50',
        ]);

        Employee::create($request->only(['emplno', 'emplnm', 'depano', 'depanm']));

        return redirect()->route('admin.employees')
            ->with('success', '員工新增成功');
    }

    /**
     * 使用者管理
     */
    public function users()
    {
        $users = User::with('employee')->orderBy('acc')->get();
        return view('admin.users', compact('users'));
    }

    /**
     * 新增使用者頁面
     */
    public function createUser()
    {
        $employees = Employee::orderBy('emplno')->get();
        return view('admin.user-form', compact('employees'));
    }

    /**
     * 儲存新使用者
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'acc' => 'required|string|max:20|unique:users,acc',
            'password' => 'required|string|min:4',
            'prio' => 'required|in:0,1,2',
            'emplno' => 'nullable|exists:employees,emplno',
        ]);

        User::create([
            'acc' => $request->acc,
            'password' => $request->password,
            'prio' => $request->prio,
            'emplno' => $request->emplno,
        ]);

        return redirect()->route('admin.users')
            ->with('success', '使用者新增成功');
    }
}
