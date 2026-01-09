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
        <form method="POST" action="{{ route('studentdb.update', $studentdb->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">รหัสครู</label>
                <input type="text" class="form-control" name="stdid" value="{{ $studentdb->stdid }}">
            </div>

            <div class="mb-3">
                <label class="form-label">ชื่อครู</label>
                <input type="text" class="form-control" name="stdname" value="{{ $studentdb->stdname }}">
            </div>

            <div class="mb-3">
                <label class="form-label">แผนกวิชา</label>
                <input type="text" class="form-control" name="major" value="{{ $studentdb->major }}">
            </div>

            <div class="mb-3">
                <label class="form-label">เบอร์โทร</label>
                <input type="text" class="form-control" name="telephone" value="{{ $studentdb->telephone }}">
            </div>

            <div class="mb-3">
                <input type="submit" class="form-control" value="บันทึก">
            </div>
        </form>
    </div>
</body>

</html>