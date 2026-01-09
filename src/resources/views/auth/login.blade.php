<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="utf-8">
    <title>員工搭伙管理系統</title>
</head>
<body style="background-image: url('{{ asset('img/crayon15.jpg') }}');">
    <form method="post" action="{{ route('login') }}">
        @csrf
        <div align="center"><img src="{{ asset('img/crayon03.gif') }}" height="150" width="146"></div>
        <div align="center">
            <label for="acc">使用者帳號:</label><br>
            <input type="text" name="acc" size="10" value="{{ old('acc') }}" /><br>
            <label for="pass">密碼:</label><br>
            <input type="password" name="pass" size="10" />
        </div><br>
        @if ($errors->has('login'))
            <div align="center" style="color: red;">{{ $errors->first('login') }}</div><br>
        @endif
        <center>
            <input type="submit" value="登入" style="font-size: 16px;" />
        </center>
    </form>
</body>
</html>
