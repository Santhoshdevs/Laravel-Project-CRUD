<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1"  cellpadding="10">
        <tr>
            <th>name</th>
            <th>email</th>
            <th>tell</th>
            <th>Imagefile</th>
            <th>update/delete</th>
            
            
</tr>

@foreach($data as $row)

<tr>
     <td>{{$row->name}}</td>
     <td>{{$row->email}}</td>
     <td>{{$row->tell}}</td>

     <td><img src="{{asset('images/'.$row->img)}}"width="100"></td>

     <td>
        <button><a href="/edit/{{$row->id}}">edit</a></button>
        <button> <a href="/delete/{{$row->id}}">delete</a></button>

</td>
</tr>
@endforeach
</body>
</html>