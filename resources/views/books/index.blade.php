<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @foreach($books as $book)
            <h1 style="color: aqua;">Title = {{$book->title}}</h1>
            <h1 style="color: lightblue;">Rak = {{$book->bookshelf->name}}</h1>
        @endforeach
</body>
</html>