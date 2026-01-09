<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="utf-8">
    <title>搭伙報表</title>
</head>
<body style="background-color:rgb(255, 255, 204);">
    <br>
    <center>
        <h4 style="text-decoration: underline;">搭伙報表查詢</h4>

        <form action="{{ route('admin.report') }}" method="GET">
            <table border="1">
                <tr>
                    <td>起始日期：</td>
                    <td><input type="date" name="start_date" value="{{ $startDate }}"></td>
                </tr>
                <tr>
                    <td>終止日期：</td>
                    <td><input type="date" name="end_date" value="{{ $endDate }}"></td>
                </tr>
            </table>
            <br>
            <input type="submit" value="查詢" style="background-color: rgb(0,128,255); color: white; font-size: 16px;">
        </form>

        @if($meals->count() > 0)
            <br>
            <h4>查詢結果（{{ $startDate }} ~ {{ $endDate }}，共 {{ $meals->count() }} 筆）</h4>
            <table border="1">
                <tr>
                    <th>日期</th>
                    <th>工號</th>
                    <th>姓名</th>
                    <th>部門</th>
                    <th>餐費</th>
                    <th>餐別</th>
                    <th>餐型</th>
                    <th>數量</th>
                    <th>地點</th>
                </tr>
                @foreach($meals as $meal)
                    <tr>
                        <td>{{ $meal->mdate->format('Y-m-d') }}</td>
                        <td>{{ $meal->emplno }}</td>
                        <td>{{ $meal->employee->emplnm ?? '' }}</td>
                        <td>{{ $meal->employee->depanm ?? '' }}</td>
                        <td>{{ $meal->mfee }}</td>
                        <td>{{ $meal->mtype }}</td>
                        <td>{{ $meal->mealid }}</td>
                        <td>{{ $meal->mealnm }}</td>
                        <td>{{ $meal->mwhere }}</td>
                    </tr>
                @endforeach
            </table>

            <br>
            <h4>統計</h4>
            <table border="1">
                <tr>
                    <th>項目</th>
                    <th>數量</th>
                </tr>
                <tr>
                    <td>午餐總數</td>
                    <td>{{ $meals->where('mtype', '午')->sum('mealnm') }}</td>
                </tr>
                <tr>
                    <td>晚餐總數</td>
                    <td>{{ $meals->where('mtype', '晚')->sum('mealnm') }}</td>
                </tr>
                <tr>
                    <td>葷食總數</td>
                    <td>{{ $meals->where('mealid', '葷')->sum('mealnm') }}</td>
                </tr>
                <tr>
                    <td>素食總數</td>
                    <td>{{ $meals->where('mealid', '素')->sum('mealnm') }}</td>
                </tr>
                <tr>
                    <td>泰餐總數</td>
                    <td>{{ $meals->where('mealid', '泰')->sum('mealnm') }}</td>
                </tr>
                <tr>
                    <th>合計</th>
                    <th>{{ $meals->sum('mealnm') }}</th>
                </tr>
            </table>
        @else
            <br>
            <p>查無資料</p>
        @endif

        <br>
        <a href="{{ route('admin.dashboard') }}">回管理頁面</a><br>
    </center>
</body>
</html>
