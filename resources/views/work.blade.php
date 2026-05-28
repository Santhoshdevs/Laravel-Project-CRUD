<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/store" method="post" enctype="multipart/form-data">
        @csrf
        <label for="name">name</label>
        <input type="text" name="name" id="name"><br><br>
        <label for="email">email</label>
        <input type="email" name="email" id="email"><br><br>
        <label for="tell">number</label>
        <input type="tell" name="tell" id="tell"><br><br>
        <input type="file" name="img" ><br><br>
        <input type="submit">
        
</form>
</body>
</html>
