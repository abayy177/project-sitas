<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <h1>Tambah Condition </h1>
  <form method="POST" action="{{ route('condition.store') }}">
        @csrf
        Kondisi
        <input type="Text" name="condition_name">
     <button type="submit" >Submit</button>
    </form>
</body>
</html>