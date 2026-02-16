<!DOCTYPE html>
<html>
<head>
    <title>پروفایل</title>
</head>
<body>
{{--<h2>{{$username}}</h2>--}}
<h1>به صفحه پروفایل خوش اومدی!</h1>
<p>این اولین ویوی من در لاراول هست</p>
<ol>
@foreach($arr as $Arr)
        <li @if($loop->iteration % 2 == 0){
            style="color: red" }

        @elseif($loop->iteration % 2 == 1){
            style="color: green "}
        @endif>
            کاربر شماره{{$loop->iteration}} {{$Arr}}
        </li>
@endforeach
</ol>
</body>
</html>
