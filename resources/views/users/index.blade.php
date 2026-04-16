<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    
    <body style="color: black;">
        @foreach($users as $user)
            <h1 style="color: red;">BIJI {{$user->first_name}}</h1>
            <h1 style="color: aqua;">{{$user->username}}</h1>
            <h1 style="color: magenta;">{{$user->npm}}</h1>
        @endforeach
    </body>
</html>