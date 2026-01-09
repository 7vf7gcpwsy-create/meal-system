<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="utf-8">
    <title>止伙作業</title>
</head>
<body style="background-color:rgb(255, 255, 204);">
    <br>
    <center>
        <h4 style="text-decoration: underline;">止伙查詢作業</h4>

        @if (session('success'))
            <div style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.search-meals') }}" method="POST">
            @csrf
            <table border="1">
                <tr>
                    <td>起始日期：</td>
                    <td><input type="date" name="start_date" value="{{ $search['start_date'] ?? date('Y-m-d') }}" required></td>
                </tr>
                <tr>
                    <td>終止日期：</td>
                    <td><input type="date" name="end_date" value="{{ $search['end_date'] ?? date('Y-m-d') }}" required></td>
                </tr>
                <tr>
                    <td>員工工號：</td>
                    <td>
                        <select name="emplno">
                            <option value="">-- 全部 --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->emplno }}" {{ isset($search['emplno']) && $search['emplno'] == $emp->emplno ? 'selected' : '' }}>
                                    {{ $emp->emplno }} {{ $emp->emplnm }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                </tr>
            </table>
            <br>
            <input type="submit" value="查詢" style="background-color: rgb(0,128,255); color: white; font-size: 16px;">
        </form>

        @if(isset($meals) && $meals->count() > 0)
            <br>
            <h4>查詢結果（共 {{ $meals->count() }} 筆）</h4>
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
                    <th>操作</th>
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
                        <td>
                            <form action="{{ route('admin.delete-meal', $meal) }}" method="POST" style="display: inline;" onsubmit="return confirm('確定要刪除此筆搭伙記錄？');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color: red; cursor: pointer;">刪除</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>
        @elseif(isset($meals))
            <br>
            <p>查無資料</p>
        @endif

        <br>
        <div align="center"><img src="{{ asset('img/crayon13.gif') }}" height="167" width="210"></div><br>
        <a href="{{ route('admin.dashboard') }}">回管理頁面</a><br>
    </center>
</body>
</html>
