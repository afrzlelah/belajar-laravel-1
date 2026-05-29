<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blogs</title>
    <style>
        body{
            display: flex;
            justify-content: center;
            align-content: center;
        }
        .container-artikel{
            display: flex;
            gap: 20px;
            
        }
        .card-artikel{
            background-color: #e6e6e6;
            border: 20px;
            padding:10px;
            
        }
    </style>
</head>

<body>
    
    <div class="container-artikel">
        @foreach ($artikels as $artikel)
        <div class="card-artikel">
            <h2>{{$artikel['judul']}}</h2>
            <p>{{$artikel['paragraf']}}</p>
        </div>
        @endforeach
    </div>
        



</body>
</html>