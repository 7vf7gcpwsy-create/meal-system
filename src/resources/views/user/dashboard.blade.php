<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="utf-8">
    <title>個人搭伙管理</title>
</head>
<body style="background-image: url('{{ asset('img/crayon11.jpg') }}');">
    <div align="center">
        <div align="center"><img src="{{ asset('img/crayon12.gif') }}" height="113" width="193"></div>

        @if (session('success'))
            <div style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
        @endif

        <table height="35" border="1">
            <tr>
                <th width="100"><a href="{{ route('user.order-meal') }}">本日搭伙</a></th>
                <th width="100"><a href="{{ route('user.cancel-meal') }}">止伙</a></th>
                <th width="100"><a href="{{ route('user.my-meals') }}">搭伙查詢</a></th>
                <th width="100"><a href="{{ route('user.cancel-meal') }}">批次止伙</a></th>
            </tr>
        </table>
        <br>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" style="background: none; border: none; color: blue; text-decoration: underline; cursor: pointer;">登出</button>
        </form>
    </div>
</body>
</html>
