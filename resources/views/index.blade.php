<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>قائمة الطلبة</h1> 
<form action="/students" method="POST"> 
    @csrf 
    <input type="text" name="name" placeholder="االسم"><br><br> 
    <input type="email" name="email" placeholder="البريد اإللكتروني"><br><br> 
    <input type="number" name="age" placeholder="العمر"><br><br> 
    <button type="submit">إضافة طالب</button> 
</form> 
<hr>    
@foreach($students as $student) 
<p> 
{{ $student->name }} | 
{{ $student->email }} | 
{{ $student->age }} سنة 
</p> 
@endforeach
</body>
</html>