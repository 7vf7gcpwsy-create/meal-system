<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="utf-8">
    <title>新增員工資料</title>
</head>
<body style="background-color:rgb(255, 255, 204);">
    <br>
    <center>
        <form action="{{ route('admin.store-employee') }}" method="POST">
            @csrf

            @if ($errors->any())
                <div style="color: red;">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div><br>
            @endif

            員工工號：<input type="text" name="emplno" required><br>
            員工姓名：<input type="text" name="emplnm" required><br>
            部門編號：<input type="text" name="depano" required><br>
            部門名稱：<input type="text" name="depanm" required><br>
            <br>
            <input type="submit" value="新增資料" style="background-color: rgb(0,128,255); color: white; font-size: 16px;">
            <input type="reset" value="重新填寫" style="background-color: rgb(0,128,255); color: white; font-size: 16px;">
        </form>

        <div align="center"><img src="{{ asset('img/crayon13.gif') }}" height="167" width="210"></div><br>
        <a href="{{ route('admin.dashboard') }}">回管理頁面</a><br>
    </center>
</body>
</html>
