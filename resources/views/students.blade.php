<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h2>รายชื่อนักศึกษา</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>รหัสนักศึกษา</th>
            <th>ชื่อ-สกุล</th>
            <th>สาขา</th>
        </tr>
        @foreach ($students as $s)
        <tr>
            <td>{{$s['stdid']}}</td>
            <td>{{$s['stdname']}}</td>
            <td>{{$s['major']}}</td>
        </tr>
        @endforeach
    </table>
    <h3>เพิ่มนักศึกษาใหม่</h3>
    <form method="POST" action="{{route('student.create')}}">
        @csrf
        <input type="text" name="stdid" placeholder="รหัสนักศึกษา">
        <input type="text" name="stdname" placeholder="ชื่อ-สกุล">
        <input type="text" name="major" placeholder="สาขา">
        <button type="submit">เพิ่มข้อมูล</button>
    </form>
    <h3>ลบข้อมูล</h3>
    <form method="POST" action="{{route('student.delete')}}">
        @csrf
        <input type="text" name="stdid" placeholder="รหัสนักศึกษา">
        <button type="submit">ลบ</button>
    </form>

    <h3>แก้ไขข้อมูล</h3>
    <form method="POST" action="{{route('student.update')}}">
        @csrf
        <input type="text" name="stdid" placeholder="รหัสนักศึกษา">
        <input type="text" name="stdname" placeholder="ชื่อ-สกุล">
        <input type="text" name="major" placeholder="สาขา">
        <button type="submit">เพิ่มข้อมูล</button>
    </form>
</body>
</html>