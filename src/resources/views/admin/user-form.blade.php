<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="utf-8">
    <title>新增使用者</title>
</head>
<body style="background-color:rgb(255, 255, 204);">
    <br>
    <center>
        <form action="{{ route('admin.store-user') }}" method="POST">
            @csrf
            <h4 style="text-decoration: underline;">使用者新增</h4>

            @if ($errors->any())
                <div style="color: red;">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div><br>
            @endif

            帳號：<input type="text" name="acc" placeholder="請輸入帳號" required><br>
            密碼：<input type="password" name="password" placeholder="請輸入密碼" required><br>
            權限：<select name="prio">
                <option value="2">一般員工</option>
                <option value="1">部門主管</option>
                <option value="0">超級管理員</option>
            </select><br>
            關聯員工：<select name="emplno">
                <option value="">-- 無 --</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->emplno }}">{{ $emp->emplno }} {{ $emp->emplnm }}</option>
                @endforeach
            </select><br><br>
            <button type="submit" style="background-color: rgb(0,128,255); color: white; font-size: 16px;">新增</button>
        </form>

        <div align="center"><img src="{{ asset('img/crayon08.jpg') }}" height="200" width="200"></div>
        <a href="{{ route('admin.dashboard') }}">回管理頁面</a><br>
    </center>
</body>
</html>
