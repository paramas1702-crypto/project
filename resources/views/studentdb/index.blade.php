<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
    <h3>ตรางข้อมูลนักศึกษา</h3>
    <table class="table table-stript">
        <thead>
            <th>
                <a href="{{ route('studentdb.create') }}"><button class="btn btn-primary btn-sm">เพิ่ม</button></a>
            </th>
            <th>stdid</th>
            <th>stdname</th>
            <th>major</th>
            <th>telephone</th>
        </thead>
        <tbody>
            @foreach ($studentdb as $row)
            <tr>
                <td>{{ $row->id }}</td>
                <td>{{ $row->stdid }}</td>
                <td>{{ $row->stdname }}</td>
                <td>{{ $row->major }}</td>
                <td>{{ $row->telephone }}</td>
                <td>
                    <a href="{{ route('studentdb.edit', $row->id) }}"><button class="btn btn-success btn-sm">แก้ไข</button></a>
                    <form method="POST" action="{{ route('studentdb.destroy', $row->id) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">ลบ</button>
                    </form>
                </td>
            </tr>
             @endforeach
        </tbody>
    </table>
    </div>
</body>
</html>