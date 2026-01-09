<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Meal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ManagerController extends Controller
{
    /**
     * 取得部門前三碼
     */
    private function getDepartmentPrefix(): string
    {
        return substr(Auth::user()->employee->depano ?? '', 0, 3);
    }

    /**
     * 部門主管首頁 (對應 manager.php)
     */
    public function dashboard()
    {
        $depPrefix = $this->getDepartmentPrefix();
        $today = Carbon::today();

        // 取得本部門員工
        $employees = Employee::active()
            ->sameDepartment($depPrefix)
            ->orderBy('emplno')
            ->get();

        // 取得本部門今日搭伙
        $todayMeals = Meal::with('employee')
            ->whereDate('mdate', $today)
            ->byDepartment($depPrefix)
            ->get();

        return view('manager.dashboard', compact('employees', 'todayMeals', 'today'));
    }

    /**
     * 指定搭伙頁面
     */
    public function assignMeal()
    {
        $depPrefix = $this->getDepartmentPrefix();
        $employees = Employee::active()
            ->sameDepartment($depPrefix)
            ->orderBy('emplno')
            ->get();

        return view('manager.assign-meal', compact('employees'));
    }

    /**
     * 儲存指定搭伙
     */
    public function storeMeal(Request $request)
    {
        $depPrefix = $this->getDepartmentPrefix();

        $request->validate([
            'mdate' => 'required|date',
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

        return redirect()->route('manager.dashboard')
            ->with('success', '搭伙資料已儲存');
    }

    /**
     * 止伙查詢
     */
    public function cancelMeal(Request $request)
    {
        $depPrefix = $this->getDepartmentPrefix();
        $employees = Employee::active()
            ->sameDepartment($depPrefix)
            ->orderBy('emplno')
            ->get();

        $meals = null;

        if ($request->has('start_date') && $request->has('end_date')) {
            $query = Meal::with('employee')
                ->whereBetween('mdate', [$request->start_date, $request->end_date])
                ->byDepartment($depPrefix);

            if ($request->emplno) {
                $query->where('emplno', $request->emplno);
            }

            $meals = $query->orderBy('mdate')->orderBy('emplno')->get();
        }

        return view('manager.cancel-meal', compact('employees', 'meals'))
            ->with('search', $request->all());
    }

    /**
     * 刪除搭伙記錄
     */
    public function deleteMeal(Meal $meal)
    {
        $depPrefix = $this->getDepartmentPrefix();

        // 驗證員工是否屬於該部門
        if (substr($meal->employee->depano, 0, 3) !== $depPrefix) {
            return back()->withErrors(['error' => '您只能刪除本部門的搭伙記錄']);
        }

        $meal->delete();
        return back()->with('success', '搭伙記錄已刪除');
    }
}
