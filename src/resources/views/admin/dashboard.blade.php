<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zh-TW">
<head>
    <meta charset="utf-8">
    <title>搭伙資料管理系統</title>
</head>
<body style="background-color:rgb(255, 255, 204);">
    <p align="center">搭伙管理</p>

    @if (session('success'))
        <div align="center" style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
    @endif

    <form name="表單" method="get" action="{{ route('admin.report') }}">
        <div align="center">
            啟始日期：<input type="date" name="start_date" value="{{ date('Y-m-d') }}"><br>
            終止日期：<input type="date" name="end_date" value="{{ date('Y-m-d') }}"><br><br>
            <input type="submit" value="搭伙匯出作業" style="font-size: 16px; background-color: rgb(0,128,255); color: white;">
        </div>
    </form>

    <center>
        <div align="center"><img src="{{ asset('img/crayon07.jpg') }}" height="100" width="200"></div>
        <br>
        <a href="{{ route('admin.report', ['start_date' => date('Y-m-01'), 'end_date' => date('Y-m-t')]) }}">本月搭伙查詢</a><br><br>

        <table style="text-align: center; width: 250px;" border="1">
            <tbody>
                <tr>
                    <td style="height: 35px; width: 120px; text-align: center;"><a href="{{ route('admin.assign-meal') }}">指定搭伙</a></td>
                    <td style="height: 35px; width: 120px; text-align: center;"><a href="{{ route('admin.batch-meal') }}">批次搭伙</a></td>
                </tr>
                <tr>
                    <td style="height: 35px; width: 120px; text-align: center;"><a href="{{ route('admin.create-user') }}">新增使用者</a></td>
                    <td style="height: 35px; width: 120px; text-align: center;"><a href="{{ route('admin.create-employee') }}">新增搭伙員工</a></td>
                </tr>
                <tr>
                    <td style="height: 35px; width: 120px; text-align: center;"><a href="{{ route('admin.employees') }}">員工資料</a></td>
                    <td style="height: 35px; width: 120px; text-align: center;"><a href="{{ route('admin.cancel-meal') }}">止伙</a></td>
                </tr>
                <tr>
                    <td style="height: 35px; width: 120px; text-align: center;" colspan="2"><a href="{{ route('admin.cancel-meal') }}">批次止伙 / 全廠止伙</a></td>
                </tr>
            </tbody>
        </table>
        <br>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" style="background: none; border: none; color: blue; text-decoration: underline; cursor: pointer;">登出</button>
        </form>
        <div align="center"><img src="{{ asset('img/crayon10.jpg') }}" height="492" width="540"></div>
    </center>
</body>
</html>
