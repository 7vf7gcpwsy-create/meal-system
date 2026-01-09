<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="utf-8">
    <title>批次搭伙</title>
</head>
<body style="background-color:rgb(255, 255, 204);">
    <br>
    <center>
        <form action="{{ route('admin.store-batch-meal') }}" method="POST">
            @csrf
            <h4 style="text-decoration: underline;">批次搭伙作業</h4>

            @if ($errors->any())
                <div style="color: red;">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div><br>
            @endif

            <table border="1">
                <tr>
                    <td>起始日期：</td>
                    <td><input type="date" name="start_date" required></td>
                </tr>
                <tr>
                    <td>終止日期：</td>
                    <td><input type="date" name="end_date" required></td>
                </tr>
                <tr>
                    <td>員工工號：</td>
                    <td>
                        <select name="emplno">
                            @foreach($employees as $emp)
                                <option value="{{ $emp->emplno }}">{{ $emp->emplno }} {{ $emp->emplnm }}</option>
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>餐費：</td>
                    <td>
                        <select name="mfee">
                            <option value="自">自費</option>
                            <option value="加">加班</option>
                            <option value="值">值班</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>餐別：</td>
                    <td>
                        <select name="mtype">
                            <option value="午">午餐</option>
                            <option value="晚">晚餐</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>餐型：</td>
                    <td>
                        <select name="mealid">
                            <option value="葷">葷食</option>
                            <option value="素">素食</option>
                            <option value="泰">泰餐</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>數量：</td>
                    <td>
                        <select name="mealnm">
                            @for($i = 1; $i <= 9; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>地點：</td>
                    <td>
                        <select name="mwhere">
                            <option value="地下室">地下室</option>
                            <option value="現場">現場</option>
                            <option value="宿舍">宿舍</option>
                            <option value="虎溪廠">虎溪廠</option>
                            <option value="虎溪宿舍">虎溪宿舍</option>
                            <option value="守衛室">守衛室</option>
                        </select>
                    </td>
                </tr>
            </table>
            <br>
            <input type="submit" value="批次新增" style="background-color: rgb(0,128,255); color: white; font-size: 16px;">
            <input type="reset" value="重新填寫" style="background-color: rgb(0,128,255); color: white; font-size: 16px;">
        </form>

        <div align="center"><img src="{{ asset('img/crayon13.gif') }}" height="167" width="210"></div><br>
        <a href="{{ route('admin.dashboard') }}">回管理頁面</a><br>
    </center>
</body>
</html>
