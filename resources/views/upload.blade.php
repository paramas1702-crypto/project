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
        <h1>หน้าอัพโหลดรูปภาพ</h1>
        @if (session('success'))
            <div class="alert alert-primary" role="alert">
                {{ session('success')}}
            </div>
        @endif
        <form method="POST" action="{{ route('upload.store')}}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">ชื่อรูป</label>
                <input type="text" class="form-control" name="title" value="">
            </div>

            <div class="mb-3">
                <label class="form-label">เลือกรูป</label>
                <input type="file" class="form-control" name="image" value="">
            </div>

            <div class="mb-3">
                <input type="submit" class="btn btn-primary" value="บันทึก">
            </div>
            
        </form>
        <div class="row">
            @foreach ($images as $rw)
                <div class="col-2">
                 <div class="card" style="width: 10rem;">
                        <img src="{{ asset('uploads/'.$rw->filename) }}" class="card-img-top" alt="...">
                        <div class="card-body">
                           <h5 class="card-title">{{ $rw->title }}</h5>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>