<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="utf-8">
    <title>指定搭伙（部門）</title>
</head>
<body style="background-color:rgb(255, 255, 204);">
    <form action="{{ route('manager.store-meal') }}" method="POST">
        @csrf
        <div style="text-align: center;">指定搭伙作業（部門主管）</div><br>
        <div align="center"><img src="{{ asset('img/crayon01.jpg') }}" height="113" width="150"></div><br>

        @if ($errors->any())
            <div align="center" style="color: red;">
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div><br>
        @endif

        <div align="center">
            <table height="35" border="1">
                <tr>
                    <td style="text-align: center;" width="140" height="70">
                        日期：<input style="text-align:center;" type="date" name="mdate" required>
                    </td>
                    <td colspan="3" rowspan="1" width="140" height="35">
                        ※只能為本部門員工搭伙
                    </td>
                </tr>
                <tr>
                    <td width="140" height="35">工號：
                        <select name="emplno" id="emplno">
                            @foreach($employees as $emp)
                                <option value="{{ $emp->emplno }}">{{ $emp->emplno }}{{ $emp->emplnm }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td width="100" height="35">餐費:
                        <select name="mfee" id="mfee">
                            <option value="自">自費</option>
                            <option value="加">加班</option>
                            <option value="值">值班</option>
                        </select>
                    </td>
                    <td width="100" height="35">數量：
                        <select name="mealnm">
                            @for($i = 1; $i <= 9; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </td>
                    <td width="100">餐別:
                        <select name="mtype" id="mtype">
                            <option value="午">午餐</option>
                            <option value="晚">晚餐</option>
                        </select>
                    </td>
                    <td width="100" height="35">餐型:
                        <select name="mealid" id="mealid">
                            <option value="葷">葷食</option>
                            <option value="素">素食</option>
                            <option value="泰">泰餐</option>
                        </select>
                    </td>
                    <td width="120" height="35">地點:
                        <select name="mwhere" id="mwhere">
                            <option value="地下室">地下室</option>
                            <option value="現場">現場</option>
                            <option value="宿舍">宿舍</option>
                            <option value="虎溪廠">虎溪廠</option>
                            <option value="虎溪宿舍">虎溪宿舍</option>
                            <option value="守衛室">守衛室</option>
                        </select>
                    </td>
                    <th width="100" height="35">
                        <input type="submit" value="搭伙" style="height: 30px; width: 80px; font-size: 16px; background-color: rgb(0,128,255); color: white;">
                    </th>
                </tr>
            </table>
        </div>
    </form>

    <div align="center"><img src="{{ asset('img/crayon06.jpg') }}" height="256" width="413"></div>

    <center>
        <a href="{{ route('manager.dashboard') }}">回管理頁面</a><br>
    </center>
</body>
</html>
