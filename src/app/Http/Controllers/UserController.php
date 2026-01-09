<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Meal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserController extends Controller
{
    /**
     * 取得部門前三碼
     */
    private function getDepartmentPrefix(): string
    {
        return substr(Auth::user()->employee->depano ?? '', 0, 3);
    }

    /**
     * 員工首頁 (對應 user.php)
     */
    public function dashboard()
    {
        $user = Auth::user();
        $today = Carbon::today();

        // 取得本人近期搭伙記錄
        $myMeals = Meal::where('emplno', $user->emplno)
            ->where('mdate', '>=', $today)
            ->orderBy('mdate')
            ->limit(10)
            ->get();

        return view('user.dashboard', compact('myMeals', 'today'));
    }

    /**
     * 搭伙申請頁面 (對應 product.php)
     */
    public function orderMeal()
    {
        $user = Auth::user();
        $depPrefix = $this->getDepartmentPrefix();

        // 取得同部門員工（供選擇）
        $employees = Employee::active()
            ->sameDepartment($depPrefix)
            ->orderBy('emplno')
            ->get();

        // 判斷是否為訪客（工號以 9 開頭）
        $isGuest = str_starts_with($user->emplno, '9');

        // 判斷目前可選的餐別
        $now = Carbon::now('Asia/Taipei');
        $today = Carbon::today('Asia/Taipei');
        $lunchDeadline = $today->copy()->setTime(9, 30);
        $dinnerDeadline = $today->copy()->setTime(14, 30);

        $canOrderLunch = $now->lt($lunchDeadline);
        $canOrderDinner = $now->lt($dinnerDeadline);
        $isOrderTime = $canOrderLunch || $canOrderDinner;

        // 最小可選日期
        if ($now->lt($dinnerDeadline)) {
            $minDate = $today->toDateString();
        } else {
            $minDate = $today->copy()->addDay()->toDateString();
        }

        return view('user.order-meal', compact(
            'employees',
            'isGuest',
            'canOrderLunch',
            'canOrderDinner',
            'isOrderTime',
            'minDate'
        ));
    }

    /**
     * 儲存搭伙申請
     */
    public function storeMeal(Request $request)
    {
        $user = Auth::user();
        $depPrefix = $this->getDepartmentPrefix();

        $request->validate([
            'mdate' => 'required|date|after_or_equal:today',
            'emplno' => 'required|exists:employees,emplno',
            'mfee' => 'required|in:自,加,值',
            'mtype' => 'required|in:午,晚',
            'mealid' => 'required|in:葷,素,泰',
            'mealnm' => 'required|integer|min:1|max:9',
            'mwhere' => 'required|in:地下室,現場,宿舍,虎溪廠,虎溪宿舍,守衛室',
        ]);

        // 驗證員工是否屬於該部門
        $employee = Employee::where('emplno', $request->emplno)->first();
        if (substr($employee->depano, 0, 3) !== $depPrefix) {
            return back()->withErrors(['emplno' => '您只能為本部門員工搭伙']);
        }

        // 訪客只能點 1 份
        if (str_starts_with($user->emplno, '9') && $request->mealnm > 1) {
            // 訪客可以多份，非訪客只能 1 份
        } elseif (!str_starts_with($user->emplno, '9') && $request->mealnm > 1) {
            return back()->withErrors(['mealnm' => '非外賓帳號只能申請 1 份']);
        }

        // 檢查時間限制
        $mdate = Carbon::parse($request->mdate);
        if (!Meal::canOrderForDate($mdate, $request->mtype)) {
            return back()->withErrors(['mtype' => '已超過搭伙時間限制']);
        }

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

        return redirect()->route('user.dashboard')
            ->with('success', '搭伙申請已完成');
    }

    /**
     * 我的搭伙查詢
     */
    public function myMeals(Request $request)
    {
        $user = Auth::user();

        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->toDateString();

        $meals = Meal::where('emplno', $user->emplno)
            ->whereBetween('mdate', [$startDate, $endDate])
            ->orderBy('mdate')
            ->get();

        return view('user.my-meals', compact('meals', 'startDate', 'endDate'));
    }

    /**
     * 止伙（取消搭伙）
     */
    public function cancelMeal(Request $request)
    {
        $user = Auth::user();
        $depPrefix = $this->getDepartmentPrefix();

        $employees = Employee::active()
            ->sameDepartment($depPrefix)
            ->orderBy('emplno')
            ->get();

        $meals = null;

        if ($request->has('start_date') && $request->has('end_date')) {
            $query = Meal::with('employee')
                ->whereBetween('mdate', [$request->start_date, $request->end_date]);

            if ($request->emplno) {
                $query->where('emplno', $request->emplno);
            } else {
                // 只能看同部門的
                $query->byDepartment($depPrefix);
            }

            $meals = $query->orderBy('mdate')->orderBy('emplno')->get();
        }

        return view('user.cancel-meal', compact('employees', 'meals'))
            ->with('search', $request->all());
    }

    /**
     * 刪除搭伙記錄
     */
    public function deleteMeal(Meal $meal)
    {
        $user = Auth::user();
        $depPrefix = $this->getDepartmentPrefix();

        // 驗證員工是否屬於該部門
        if (substr($meal->employee->depano, 0, 3) !== $depPrefix) {
            return back()->withErrors(['error' => '您只能刪除本部門的搭伙記錄']);
        }

        $meal->delete();
        return back()->with('success', '搭伙記錄已刪除');
    }
}
