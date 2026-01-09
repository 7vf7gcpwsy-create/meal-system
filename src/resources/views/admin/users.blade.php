<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="utf-8">
    <title>使用者管理</title>
</head>
<body style="background-color:rgb(255, 255, 204);">
    <br>
    <center>
        <h4 style="text-decoration: underline;">使用者管理</h4>

        @if (session('success'))
            <div style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
        @endif

        <table border="1">
            <tr>
                <th>帳號</th>
                <th>員工工號</th>
                <th>權限</th>
            </tr>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->acc }}</td>
                    <td>{{ $user->emplno ?? '-' }}</td>
                    <td>
                        @switch($user->prio)
                            @case(0) 超級管理員 @break
                            @case(1) 部門主管 @break
                            @default 一般員工
                        @endswitch
                    </td>
                </tr>
            @endforeach
        </table>

        <br>
        <a href="{{ route('admin.create-user') }}" style="background-color: rgb(0,128,255); color: white; padding: 5px 10px; text-decoration: none;">新增使用者</a>
        <br><br>
        <div align="center"><img src="{{ asset('img/crayon08.jpg') }}" height="200" width="200"></div>
        <a href="{{ route('admin.dashboard') }}">回管理頁面</a><br>
    </center>
</body>
</html>
