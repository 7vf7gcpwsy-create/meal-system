<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zh-TW">
<head>
    <meta charset="utf-8">
    <title>搭伙資料查詢</title>
</head>
<body style="background-color:rgb(255, 255, 204);">
    <p align="center">搭伙管理（部門主管）</p>

    @if (session('success'))
        <div align="center" style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
    @endif

    <center>
        <div align="center"><img src="{{ asset('img/crayon07.jpg') }}" height="100" width="200"></div>
        <br>

        <table style="text-align: center; width: 250px;" border="1">
            <tbody>
                <tr>
                    <td style="height: 35px; width: 120px; text-align: center;">
                        <a href="{{ route('manager.assign-meal') }}">指定搭伙</a>
                    </td>
                    <td style="height: 35px; width: 120px; text-align: center;">
                        <a href="{{ route('manager.cancel-meal') }}">止伙</a>
                    </td>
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
