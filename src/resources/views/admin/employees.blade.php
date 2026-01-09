<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="utf-8">
    <title>員工資料</title>
</head>
<body style="background-color:rgb(255, 255, 204);">
    <br>
    <center>
        <h4 style="text-decoration: underline;">員工資料瀏覽</h4>

        @if (session('success'))
            <div style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
        @endif

        <table border="1">
            <tr>
                <th>工號</th>
                <th>姓名</th>
                <th>部門編號</th>
                <th>部門名稱</th>
                <th>狀態</th>
            </tr>
            @foreach($employees as $emp)
                <tr>
                    <td>{{ $emp->emplno }}</td>
                    <td>{{ $emp->emplnm }}</td>
                    <td>{{ $emp->depano }}</td>
                    <td>{{ $emp->depanm }}</td>
                    <td>{{ $emp->is_active ? '在職' : '離職' }}</td>
                </tr>
            @endforeach
        </table>

        <br>
        <a href="{{ route('admin.create-employee') }}" style="background-color: rgb(0,128,255); color: white; padding: 5px 10px; text-decoration: none;">新增員工</a>
        <br><br>
        <a href="{{ route('admin.dashboard') }}">回管理頁面</a><br>
    </center>
</body>
</html>
