<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="utf-8">
    <title>本日搭伙</title>
</head>
<body style="background-color:rgb(255, 255, 204);">
    <form action="{{ route('user.store-meal') }}" method="POST">
        @csrf
        <div style="text-align: center;">本日搭伙作業</div><br>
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
                        日期：<input style="text-align:center;" type="date" name="mdate" min="{{ $minDate }}" required>
                    </td>
                    <td colspan="3" rowspan="1" width="140" height="35">
                        ※請指定本日以後搭伙日期！<br>
                        ※請點選「搭伙」以完成本日搭伙作業！
                    </td>
                </tr>
                <tr>
                    <td width="140" height="35">工號：
                        <select name="emplno" id="emplno">
                            @foreach($employees as $emp)
                                <option value="{{ $emp->emplno }}" {{ $emp->emplno == auth()->user()->emplno ? 'selected' : '' }}>
                                    {{ $emp->emplno }}{{ $emp->emplnm }}
                                </option>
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
                            @if($isGuest)
                                @for($i = 1; $i <= 9; $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            @else
                                <option value="1">1</option>
                            @endif
                        </select>
                    </td>
                    @if($isOrderTime)
                        <td width="100">餐別:
                            <select name="mtype" id="mtype">
                                @if($canOrderLunch)
                                    <option value="午">午餐</option>
                                @endif
                                @if($canOrderDinner)
                                    <option value="晚">晚餐</option>
                                @endif
                            </select>
                        </td>
                    @else
                        <td style="background-color: red;" width="100">
                            餐別:<input type="text" name="mtype" size="2" value="No" readonly />
                        </td>
                    @endif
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
                    @if($isOrderTime)
                        <th width="100" height="35">
                            <input type="submit" value="搭伙" style="height: 30px; width: 80px; font-size: 16px; background-color: rgb(0,128,255); color: white;">
                        </th>
                    @else
                        <td>
                            <span style="font-size: 24px; color: red;">目前非搭伙時間！</span>
                        </td>
                    @endif
                </tr>
            </table>
        </div>
    </form>

    <div align="center"><img src="{{ asset('img/crayon06.jpg') }}" height="256" width="413"></div>

    <center>
        ※一般搭伙時間:當日09：30以前！<br>
        ※晚餐搭伙時間:當日14：30以前！<br>
        ※多數量搭伙，請以外賓使用者帳號登入！<br>
        ※搭伙資料鍵值:《日期+工號+餐別》不可重覆！<br>
        <a href="{{ route('user.dashboard') }}">回首頁</a><br>
    </center>
</body>
</html>
